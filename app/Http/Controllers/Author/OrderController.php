<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * View orders containing author's books
     */
    public function index()
    {
        $userId = Auth::id();
        $orderItems = OrderItem::whereHas('book', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->with(['order.user', 'book'])
        ->get()
        ->groupBy('order_id');

        $orders = [];
        foreach ($orderItems as $orderId => $items) {
            $order = $items->first()->order;
            $orders[] = [
                'order_id' => $order->id,
                'customer' => $order->user->name,
                'status' => $order->status,
                'created_at' => $order->created_at,
                'books' => $items->map(function ($item) {
                    return [
                        'title' => $item->book->title,
                        'qty' => $item->qty,
                        'price' => $item->price,
                        'total' => $item->qty * $item->price
                    ];
                })
            ];
        }

        return response()->json($orders);
    }
}
