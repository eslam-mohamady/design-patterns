<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Notifications\Notifier;

final class SendTicketConfirmation
{
    public function __construct(private Notifier $notifier) {}

    public function handle(OrderPlaced $e): void
    {
        $this->notifier->send(
            $e->order->customer_email,
            'Your tickets',
            "Order #{$e->order->id} is confirmed."
        );
    }
}
