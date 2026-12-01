<?php

namespace App\Pricing;

use App\Domain\Money;

final class CouponDiscount implements DiscountStrategy
{
    private const COUPONS = ['SAVE10' => 10, 'SAVE20' => 20];

    public function appliesTo(PricingContext $c): bool
    {
        return $c->coupon !== null && isset(self::COUPONS[strtoupper($c->coupon)]);
    }

    public function discount(Money $subtotal, PricingContext $c): Money
    {
        return $subtotal->percent(self::COUPONS[strtoupper($c->coupon)]);
    }
}
