<?php

namespace App\Orders;

use App\Models\Order;

interface OrderRepository
{
    public function create(array $attributes): Order;
    public function find(int $id): ?Order;
    public function changeStatus(Order $order, string $status): Order;
    /** @return \Illuminate\Support\Collection<int, Order> */
    public function forEmail(string $email);
}
