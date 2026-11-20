<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreContact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function edit(Request $r)
    {
        return view('admin.contact.edit', ['contact' => StoreContact::firstOrCreate([]), 'editing' => $r->boolean('edit')]);
    }

    public function update(Request $r)
    {
        $d = $r->validate(['whatsapp' => 'nullable|max:50', 'phone' => 'nullable|max:50', 'email' => 'nullable|email|max:150', 'address' => 'nullable', 'maps_url' => 'nullable|url|max:1000', 'instagram' => 'nullable|max:255', 'facebook' => 'nullable|max:255']);
        StoreContact::firstOrCreate([])->update($d);

        return back()->with('success', 'Kontak toko diperbarui.');
    }
}
