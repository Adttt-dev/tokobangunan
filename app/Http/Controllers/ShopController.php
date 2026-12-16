<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function catalog(Request $request)
    {
        $activeCategory = null;
        if ($request->filled('category')) {
            $activeCategory = Category::where('slug', $request->category)->where('is_active', true)->first();
        }

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($activeCategory, fn ($query) => $query->where('category_id', $activeCategory->id))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $term = '%'.$request->search.'%';
                $query->where('name', 'like', $term)
                    ->orWhere('brand', 'like', $term)
                    ->orWhere('specification', 'like', $term);
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('shop.catalog', [
            'products' => $products,
            'categories' => Category::where('is_active', true)->withCount(['products' => fn ($query) => $query->where('is_active', true)])->orderBy('name')->get(),
            'activeCategory' => $activeCategory,
            'contact' => StoreContact::first(),
        ]);
    }

    public function showProduct(Product $product)
    {
        abort_unless($product->is_active, 404);

        $related = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($query) => $query->where('category_id', $product->category_id))
            ->latest()
            ->take(4)
            ->get();

        return view('shop.product', [
            'product' => $product->load('category'),
            'related' => $related,
            'contact' => StoreContact::first(),
        ]);
    }

    public function cart(Request $request)
    {
        $cart = collect($request->session()->get('cart', []));
        $products = Product::whereIn('id', $cart->keys())->get()->keyBy('id');
        $items = $cart->map(function ($quantity, $productId) use ($products) {
            $product = $products->get($productId);

            return $product ? ['product' => $product, 'quantity' => $quantity, 'subtotal' => $product->price * $quantity] : null;
        })->filter();

        return view('shop.cart', ['items' => $items, 'total' => $items->sum('subtotal')]);
    }

    public function addToCart(Request $request, Product $product)
    {
        abort_unless($product->is_active && $product->stock > 0, 422, 'Produk tidak tersedia.');
        $data = $request->validate(['quantity' => 'nullable|integer|min:1']);
        $quantity = $data['quantity'] ?? 1;
        $cart = $request->session()->get('cart', []);
        $currentQuantity = $cart[$product->id] ?? 0;
        $requestedTotal = $currentQuantity + $quantity;

        if ($requestedTotal > $product->stock) {
            return back()->with('error', "Stok {$product->name} kurang. Tersedia {$product->stock} {$product->unit}; jumlah di keranjang {$currentQuantity}.");
        }

        $cart[$product->id] = $requestedTotal;
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Produk masuk keranjang.');
    }

    public function updateCart(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:0']);
        $cart = $request->session()->get('cart', []);
        if ($data['quantity'] === 0) {
            unset($cart[$product->id]);
        } elseif ($data['quantity'] > $product->stock) {
            return back()->with('error', "Stok {$product->name} kurang. Tersedia {$product->stock} {$product->unit}.");
        } else {
            $cart[$product->id] = $data['quantity'];
        }
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function checkout(Request $request)
    {
        $cart = collect($request->session()->get('cart', []));
        abort_if($cart->isEmpty(), 422, 'Keranjang masih kosong.');

        $products = Product::whereIn('id', $cart->keys())->where('is_active', true)->get()->keyBy('id');
        $items = $cart->map(fn ($quantity, $id) => $products->has($id) ? [
            'product' => $products[$id], 'quantity' => $quantity, 'subtotal' => $products[$id]->price * $quantity,
        ] : null)->filter();
        abort_if($items->isEmpty(), 422, 'Produk tidak tersedia.');

        return view('shop.checkout', [
            'items' => $items,
            'total' => $items->sum('subtotal'),
            'user' => $request->user(),
        ]);
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'customer_phone' => 'required|string|max:50',
            'customer_address' => 'required|string|max:1000',
        ]);
        $cart = collect($request->session()->get('cart', []));
        abort_if($cart->isEmpty(), 422, 'Keranjang masih kosong.');

        $order = DB::transaction(function () use ($cart, $data, $request) {
            $request->user()->update([
                'phone' => $data['customer_phone'],
                'address' => $data['customer_address'],
            ]);

            $products = Product::lockForUpdate()->whereIn('id', $cart->keys())->where('is_active', true)->get()->keyBy('id');
            if ($products->count() !== $cart->count()) {
                abort(422, 'Satu atau lebih produk sudah tidak tersedia.');
            }

            $total = 0;
            foreach ($cart as $id => $quantity) {
                if ($products[$id]->stock < $quantity) {
                    abort(422, 'Stok '.$products[$id]->name.' tidak mencukupi.');
                }
                $total += $products[$id]->price * $quantity;
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'UB2-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                'customer_name' => $request->user()->name,
                'customer_phone' => $data['customer_phone'],
                'customer_address' => $data['customer_address'],
                'status_changed_at' => now(),
                'status_seen_at' => now(),
                'total_amount' => $total,
            ]);

            foreach ($cart as $id => $quantity) {
                $product = $products[$id];
                $subtotal = $product->price * $quantity;
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);
                $product->decrement('stock', $quantity);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('shop.orders.show', $order)->with('success', 'Pesanan berhasil dibuat. Menunggu konfirmasi toko.');
    }

    public function orders(Request $request)
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(10);
        $orders->getCollection()->each(function (Order $order) {
            $order->has_status_update = $order->status_changed_at && ! $order->status_seen_at;
        });
        $request->user()->orders()->whereNull('status_seen_at')->whereNotNull('status_changed_at')->update(['status_seen_at' => now()]);

        return view('shop.orders.index', ['orders' => $orders]);
    }

    public function showOrder(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('shop.orders.show', ['order' => $order->load('items')]);
    }
}
