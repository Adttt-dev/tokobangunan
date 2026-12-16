<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Order;
use App\Models\Product;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'outOfStockCount' => Product::where('stock', '<', 1)->count(),
            'pendingOrderCount' => Order::where('status', 'menunggu')->count(),
        ]);
    }
}
