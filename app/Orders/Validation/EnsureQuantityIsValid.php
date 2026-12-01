<?php

namespace App\Orders\Validation;

use App\Orders\OrderDraft;
use Closure;

final class EnsureQuantityIsValid
{
    public function handle(OrderDraft $draft, Closure $next)
    {
        if ($draft->quantity < 1 || $draft->quantity > 10) {
            throw new OrderRejected('You can order between 1 and 10 tickets.');
        }

        return $next($draft);
    }
}
