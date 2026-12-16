<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('category')->latest();

        if ($request->filled('search')) {
            $query->where(fn ($builder) => $builder
                ->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('description', 'like', '%'.$request->search.'%')
                ->orWhere('brand', 'like', '%'.$request->search.'%'));
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->query('stock') === 'habis') {
            $query->where('stock', '<', 1);
        } elseif ($request->query('stock') === 'tersedia') {
            $query->where('stock', '>', 0);
        }

        return view('admin.products.index', [
            'products' => $query->paginate(10)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'activeCategory' => $request->filled('category') ? Category::find($request->category) : null,
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Product::create($this->data($request));

        return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->data($request, $product));

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function updateStock(Request $request, Product $product)
    {
        if ($request->boolean('toggle')) {
            $product->update(['stock' => $product->stock > 0 ? 0 : 10]);
            $message = $product->stock > 0
                ? "Stok {$product->name} ditandai tersedia (10 {$product->unit})."
                : "Stok {$product->name} ditandai habis.";
        } else {
            $data = $request->validate(['stock' => 'required|integer|min:0']);
            $product->update(['stock' => $data['stock']]);
            $message = "Stok {$product->name} diperbarui menjadi {$product->stock} {$product->unit}.";
        }

        return back()->with('success', $message);
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return back()->with('success', 'Produk dihapus.');
    }

    private function data(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'brand' => 'nullable|string|max:255',
            'specification' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:40',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if (! $product || $product->name !== $data['name']) {
            $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        }

        if ($request->hasFile('image')) {
            if ($product?->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        return $data;
    }
}
