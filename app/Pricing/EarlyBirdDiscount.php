<?php

namespace App\Pricing;

use App\Domain\Money;

final class EarlyBirdDiscount implements DiscountStrategy
{
    public function __construct(
        private int $daysAhead = 30,
        private int $percent = 15,
    ) {}

    public function appliesTo(PricingContext $c): bool
    {
        return $c->today->diffInDays($c->eventDate, false) > $this->daysAhead;
    }

    public function discount(Money $subtotal, PricingContext $c): Money
    {
        return $subtotal->percent($this->percent);
    }
}
