<?php

namespace App\Pricing;

use App\Domain\Money;

/** Picks the best discount among the strategies it was given. */
final class DiscountCalculator
{
    /** @param iterable<DiscountStrategy> $strategies */
    public function __construct(private iterable $strategies) {}

    public function best(Money $subtotal, PricingContext $context): Money
    {
        $best = Money::zero();
        foreach ($this->strategies as $strategy) {
            if (! $strategy->appliesTo($context)) {
                continue;
            }
            $candidate = $strategy->discount($subtotal, $context);
            if ($candidate->cents > $best->cents) {
                $best = $candidate;
            }
        }

        return $best;
    }
}
