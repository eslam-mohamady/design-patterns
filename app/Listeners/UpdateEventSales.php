<?php

namespace App\Listeners;

use App\Events\OrderPlaced;

final class UpdateEventSales
{
    public function handle(OrderPlaced $e): void
    {
        $e->order->event()->increment('sold', $e->order->quantity);
    }
}
