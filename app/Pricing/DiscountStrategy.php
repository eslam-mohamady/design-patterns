<?php

namespace App\Pricing;

use App\Domain\Money;

interface DiscountStrategy
{
    /** How much to take off the subtotal. */
    public function discount(Money $subtotal, PricingContext $context): Money;

    /** Can this strategy apply to this order at all? */
    public function appliesTo(PricingContext $context): bool;
}
