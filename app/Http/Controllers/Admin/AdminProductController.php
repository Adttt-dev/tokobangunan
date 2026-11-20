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
    public function index(Request $r)
    {
        $q = Product::with('category')->latest();
        if ($r->filled('search')) {
            $q->where(fn ($x) => $x->where('name', 'like', '%'.$r->search.'%')->orWhere('description', 'like', '%'.$r->search.'%'));
        } if ($r->filled('category')) {
            $q->where('category_id', $r->category);
        }

return view('admin.products.index', ['products' => $q->paginate(10)->withQueryString(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product, 'categories' => Category::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        Product::create($this->data($r));

        return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::where('is_active', true)->orderBy('name')->get()]);
    }

    public function update(Request $r, Product $product)
    {
        $product->update($this->data($r, $product));

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }$product->delete();

        return back()->with('success', 'Produk dihapus.');
    }

    private function data(Request $r, ?Product $p = null): array
    {
        $d = $r->validate(['name' => 'required|string|max:255', 'category_id' => 'nullable|exists:categories,id', 'description' => 'nullable|string', 'price' => 'required|numeric|min:0', 'stock' => 'required|integer|min:0', 'unit' => 'required|string|max:40', 'is_active' => 'nullable|boolean', 'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $d['is_active'] = $r->boolean('is_active');
        if (! $p || $p->name !== $d['name']) {
            $d['slug'] = Str::slug($d['name']).'-'.Str::lower(Str::random(5));
        }if ($r->hasFile('image')) {
            if ($p?->image) {
                Storage::disk('public')->delete($p->image);
            }$d['image'] = $r->file('image')->store('products','public');
        }

return $d;
    }
}
