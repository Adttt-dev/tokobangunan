<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', ['productCount' => Product::count(), 'categoryCount' => Category::count(), 'galleryCount' => Gallery::count()]);
    }
}
