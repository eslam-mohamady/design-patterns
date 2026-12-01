<?php

namespace App\Legacy;

use App\Models\Event;
use App\Models\Order;
use Illuminate\Http\Request;

/**
 * PART 1: the "before" code. Everything lives in one method.
 * Kept only as a teaching example. We will not use it.
 */
class MessyOrderController
{
    public function store(Request $request)
    {
        $event = Event::findOrFail($request->event_id);
        $qty = (int) $request->quantity;
        if ($qty < 1 || $qty > $event->remaining()) {
            return response()->json(['error' => 'bad quantity'], 422);
        }

        $subtotal = $event->price_cents * $qty;
        $discount = 0;
        if ($request->coupon === 'SAVE10') {
            $discount = (int) ($subtotal * 0.10);
        } elseif ($request->coupon === 'SAVE20') {
            $discount = (int) ($subtotal * 0.20);
        } elseif ($qty >= 5) {
            $discount = (int) ($subtotal * 0.05);
        } elseif ($event->starts_on->diffInDays(now()) > 30) {
            $discount = (int) ($subtotal * 0.15);
        }

        if ($request->payment_method === 'card') {
            $ref = 'CARD-'.uniqid();
        } elseif ($request->payment_method === 'wallet') {
            $ref = 'WAL-'.uniqid();
        } else {
            $ref = 'CASH-'.uniqid();
        }

        $order = Order::create([
            'event_id' => $event->id,
            'customer_email' => $request->email,
            'quantity' => $qty,
            'subtotal_cents' => $subtotal,
            'discount_cents' => $discount,
            'total_cents' => $subtotal - $discount,
            'payment_method' => $request->payment_method,
            'coupon' => $request->coupon,
            'status' => 'paid',
            'payment_reference' => $ref,
        ]);
        $event->increment('sold', $qty);
        mail($request->email, 'Your ticket', 'Order '.$order->id);

        return response()->json($order, 201);
    }
}
