<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->with('items')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', [
            'order' => $order->load('items.product'),
            'statuses' => Order::STATUSES,
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', array_keys(Order::STATUSES)),
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if ($order->status !== $data['status']) {
            $data['status_changed_at'] = now();
            $data['status_seen_at'] = null;
        }
        $order->update($data);

        return back()->with('success', 'Status pesanan diperbarui dan pelanggan mendapat notifikasi.');
    }

    public function receipt(Order $order)
    {
        return view('admin.orders.receipt', ['order' => $order->load('items')]);
    }
}
