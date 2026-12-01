<?php

namespace App\Orders\Validation;

use App\Orders\OrderDraft;
use Closure;

final class EnsureEventHasCapacity
{
    public function handle(OrderDraft $draft, Closure $next)
    {
        if ($draft->quantity > $draft->event->remaining()) {
            throw new OrderRejected('Not enough tickets left.');
        }

        return $next($draft);
    }
}
