<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $this->validate($request, [
            'total_amount' => 'required|integer',
            'payment_id' => 'required',
            'items' => 'required|array'
        ]);

        $order = Order::create([
            'total_amount' => $request->total_amount,
            'payment_id' => $request->payment_id,
            'status' => 'paid'
        ]);

        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'title' => $item['title'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'image' => $item['image'],
            ]);
        }

        return response()->json([
            'message' => 'Order saved successfully'
        ]);
    }

    public function index()
    {
        return Order::with('items')->orderBy('id', 'desc')->get();
    }
}
