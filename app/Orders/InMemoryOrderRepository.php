<?php

namespace App\Orders;

use App\Models\Order;
use App\Orders\State\InvalidTransition;
use App\Orders\State\OrderState;
use Illuminate\Support\Collection;

/** A fake repository for tests and demos: keeps orders in an array, no database. */
final class InMemoryOrderRepository implements OrderRepository
{
    /** @var array<int, Order> */
    private array $orders = [];

    private int $nextId = 1;

    public function create(array $attributes): Order
    {
        $order = new Order($attributes);
        $order->forceFill(['id' => $this->nextId++]);
        $this->orders[$order->id] = $order;

        return $order;
    }

    public function find(int $id): ?Order
    {
        return $this->orders[$id] ?? null;
    }

    public function changeStatus(Order $order, string $status): Order
    {
        $state = OrderState::for($order->status);
        if (! $state->canMoveTo($status)) {
            throw new InvalidTransition("Cannot go from {$order->status} to {$status}.");
        }
        $order->status = $status;

        return $order;
    }

    public function forEmail(string $email): Collection
    {
        return collect($this->orders)
            ->filter(fn (Order $o) => $o->customer_email === $email)
            ->sortByDesc('id')
            ->values();
    }
}
