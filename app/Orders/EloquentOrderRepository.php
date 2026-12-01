<?php

namespace App\Orders;

use App\Models\Order;
use App\Orders\State\InvalidTransition;
use App\Orders\State\OrderState;

final class EloquentOrderRepository implements OrderRepository
{
    public function create(array $attributes): Order
    {
        return Order::create($attributes);
    }

    public function find(int $id): ?Order
    {
        return Order::find($id);
    }

    public function changeStatus(Order $order, string $status): Order
    {
        $state = OrderState::for($order->status);
        if (! $state->canMoveTo($status)) {
            throw new InvalidTransition("Cannot go from {$order->status} to {$status}.");
        }
        $order->update(['status' => $status]);

        return $order;
    }

    public function forEmail(string $email)
    {
        return Order::where('customer_email', $email)->latest('id')->get();
    }
}
