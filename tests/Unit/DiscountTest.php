<?php

namespace Tests\Unit;

use App\Domain\Money;
use App\Pricing\{BulkDiscount, CouponDiscount, DiscountCalculator, EarlyBirdDiscount, PricingContext};
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class DiscountTest extends TestCase
{
    private function ctx(int $qty, int $daysAhead, ?string $coupon = null): PricingContext
    {
        $today = Carbon::parse('2026-12-01');

        return new PricingContext($qty, $today->copy()->addDays($daysAhead), $today, $coupon);
    }

    private function calc(): DiscountCalculator
    {
        return new DiscountCalculator([new CouponDiscount(), new BulkDiscount(), new EarlyBirdDiscount()]);
    }

    public function test_no_discount_when_nothing_applies(): void
    {
        $this->assertSame(0, $this->calc()->best(Money::fromCents(10000), $this->ctx(1, 5))->cents);
    }

    public function test_coupon_applies_case_insensitively(): void
    {
        $this->assertSame(2000, $this->calc()->best(Money::fromCents(10000), $this->ctx(1, 5, 'save20'))->cents);
    }

    public function test_bulk_discount_at_five_tickets(): void
    {
        $this->assertSame(500, $this->calc()->best(Money::fromCents(10000), $this->ctx(5, 5))->cents);
    }

    public function test_best_discount_wins_not_the_sum(): void
    {
        // early bird 15% beats bulk 5%
        $this->assertSame(1500, $this->calc()->best(Money::fromCents(10000), $this->ctx(5, 40))->cents);
    }

    public function test_early_bird_needs_more_than_thirty_days(): void
    {
        $this->assertSame(0, $this->calc()->best(Money::fromCents(10000), $this->ctx(1, 30))->cents);
        $this->assertSame(1500, $this->calc()->best(Money::fromCents(10000), $this->ctx(1, 31))->cents);
    }

    /** The old if/elseif code in MessyOrderController paid ONLY the first rule that matched. */
    private function legacyDiscountCents(int $subtotal, int $qty, int $daysAhead, ?string $coupon): int
    {
        if ($coupon === 'SAVE10') return intdiv($subtotal * 10, 100);
        if ($coupon === 'SAVE20') return intdiv($subtotal * 20, 100);
        if ($qty >= 5) return intdiv($subtotal * 5, 100);
        if ($daysAhead > 30) return intdiv($subtotal * 15, 100);

        return 0;
    }

    public function test_strategies_are_an_intentional_business_rule_change_not_a_pure_refactor(): void
    {
        // Same order: coupon SAVE10 and an event 40 days away.
        $legacy = $this->legacyDiscountCents(10000, 1, 40, 'SAVE10');
        $new = $this->calc()->best(Money::fromCents(10000), $this->ctx(1, 40, 'SAVE10'))->cents;

        $this->assertSame(1000, $legacy);   // old code: coupon wins because it is checked first
        $this->assertSame(1500, $new);      // new code: the customer gets the best discount, early bird 15%
        $this->assertNotSame($legacy, $new);
    }

    public function test_when_only_one_rule_applies_old_and_new_agree(): void
    {
        foreach ([[1, 5, 'SAVE20'], [5, 5, null], [1, 40, null], [1, 5, null]] as [$q, $d, $c]) {
            $this->assertSame(
                $this->legacyDiscountCents(10000, $q, $d, $c),
                $this->calc()->best(Money::fromCents(10000), $this->ctx($q, $d, $c))->cents
            );
        }
    }
}
