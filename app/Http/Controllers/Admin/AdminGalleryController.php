<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGalleryController extends Controller
{
    public function index(Request $r)
    {
        return view('admin.gallery.index', ['items' => Gallery::latest()->paginate(12), 'editing' => $r->boolean('edit')]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['images' => 'required|array|min:1', 'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 'caption' => 'nullable|string|max:255']);
        foreach ($r->file('images') as $image) {
            Gallery::create(['image' => $image->store('gallery', 'public'), 'caption' => $d['caption'] ?? null]);
        }

return back()->with('success', 'Foto galeri ditambahkan.');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Foto galeri dihapus.');
    }
}
