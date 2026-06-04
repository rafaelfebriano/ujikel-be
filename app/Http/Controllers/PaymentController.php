<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;

class PaymentController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'payment_method' => 'required|in:cash,qris',
        'amount' => 'required|numeric',
    ]);

    $order = Order::find($request->order_id);

    if (!$order) {
        return response()->json([
            'message' => 'Order tidak ditemukan'
        ], 404);
    }

    $payment = Payment::create([
        'order_id' => $request->order_id,
        'payment_method' => $request->payment_method,
        'payment_status' => 'paid',
        'payment_date' => now(),
        'amount' => $request->amount,
    ]);

    $order->update([
        'status' => 'completed'
    ]);

    return response()->json([
        'message' => 'payment success',
        'data' => $payment
    ], 201);
}
}
