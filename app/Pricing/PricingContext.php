<?php

namespace App\Pricing;

use Carbon\CarbonInterface;

final class PricingContext
{
    public function __construct(
        public readonly int $quantity,
        public readonly CarbonInterface $eventDate,
        public readonly CarbonInterface $today,
        public readonly ?string $coupon = null,
    ) {}
}
