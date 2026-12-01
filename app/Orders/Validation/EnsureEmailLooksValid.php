<?php

namespace App\Orders\Validation;

use App\Orders\OrderDraft;
use Closure;

final class EnsureEmailLooksValid
{
    public function handle(OrderDraft $draft, Closure $next)
    {
        if (! filter_var($draft->email, FILTER_VALIDATE_EMAIL)) {
            throw new OrderRejected('The email address is not valid.');
        }

        return $next($draft);
    }
}
