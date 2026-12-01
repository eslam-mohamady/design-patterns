<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Orders\OrderBuilder;
use App\Orders\PlaceOrderAction;
use App\Orders\Validation\OrderRejected;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(
        Request $request,
        PlaceOrderAction $place,
    ): JsonResponse {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'email' => 'required|string',
            'quantity' => 'required|integer',
            'payment_method' => 'required|in:card,wallet,cash',
            'coupon' => 'nullable|string',
        ]);

        $draft = (new OrderBuilder())
            ->forEvent(Event::findOrFail($data['event_id']))
            ->byCustomer($data['email'])
            ->tickets($data['quantity'])
            ->payWith($data['payment_method'])
            ->withCoupon($data['coupon'] ?? null)
            ->build();

        try {
            $order = $place($draft);
        } catch (OrderRejected $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json($order, 201);
    }
}
