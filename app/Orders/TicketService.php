<?php

namespace App\Orders;

use App\Models\Order;

/** The object behind the Tickets facade. */
final class TicketService
{
    public function __construct(private PlaceOrderAction $place) {}

    public function order(OrderDraft $draft): Order
    {
        return ($this->place)($draft);
    }
}
