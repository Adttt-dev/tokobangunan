<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminStoreProfileController extends Controller
{
    public function edit(Request $r)
    {
        return view('admin.profile.edit', ['profile' => StoreProfile::firstOrCreate([], ['name' => 'Usaha Bersama 2']), 'editing' => $r->boolean('edit')]);
    }

    public function update(Request $r)
    {
        $p = StoreProfile::firstOrCreate([], ['name' => 'Usaha Bersama 2']);
        $d = $r->validate(['name' => 'required|max:150', 'tagline' => 'nullable|max:255', 'description' => 'nullable', 'address' => 'nullable', 'opening_hours' => 'nullable|max:255', 'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        if ($r->hasFile('logo')) {
            if ($p->logo) {
                Storage::disk('public')->delete($p->logo);
            }$d['logo'] = $r->file('logo')->store('store', 'public');
        }$p->update($d);

        return back()->with('success', 'Profil toko diperbarui.');
    }
}
