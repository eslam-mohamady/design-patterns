<?php

namespace App\Orders\State;

abstract class OrderState
{
    abstract public function name(): string;

    /** @return string[] names of states we may move to */
    abstract public function allowed(): array;

    public function canMoveTo(string $next): bool
    {
        return in_array($next, $this->allowed(), true);
    }

    public static function for(string $name): self
    {
        return match ($name) {
            'pending' => new PendingState(),
            'paid' => new PaidState(),
            'refunded' => new RefundedState(),
            'cancelled' => new CancelledState(),
            default => throw new \InvalidArgumentException("Unknown state: {$name}"),
        };
    }
}
