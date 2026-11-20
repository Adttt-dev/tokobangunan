<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::latest()->paginate(10)]);
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category]);
    }

    public function store(Request $r)
    {
        Category::create($this->data($r));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $r, Category $category)
    {
        $category->update($this->data($r, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function data(Request $r, ?Category $category = null): array
    {
        $d = $r->validate(['name' => 'required|string|max:100', 'description' => 'nullable|string', 'is_active' => 'nullable|boolean']);
        $d['slug'] = Str::slug($d['name']);
        if (Category::where('slug', $d['slug'])->whereKeyNot($category?->id)->exists()) {
            $d['slug'] .= '-'.Str::lower(Str::random(4));
        } $d['is_active'] = $r->boolean('is_active');

        return $d;
    }
}
