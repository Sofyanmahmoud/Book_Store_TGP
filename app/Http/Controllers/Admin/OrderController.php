<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * View all orders
     */
    public function index()
    {
        $orders = Order::with(['user', 'items.book', 'paymentMethod'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Order status updated successfully',
            'order' => $order->load(['user', 'items.book', 'paymentMethod'])
        ]);
    }

    /**
     * View single order
     */
    public function show($id)
    {
        $order = Order::with(['user', 'items.book', 'paymentMethod'])->findOrFail($id);
        return response()->json($order);
    }
}
