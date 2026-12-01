<?php

namespace App\Pricing;

use App\Domain\Money;

final class BulkDiscount implements DiscountStrategy
{
    public function __construct(
        private int $minQuantity = 5,
        private int $percent = 5,
    ) {}

    public function appliesTo(PricingContext $c): bool
    {
        return $c->quantity >= $this->minQuantity;
    }

    public function discount(Money $subtotal, PricingContext $c): Money
    {
        return $subtotal->percent($this->percent);
    }
}
