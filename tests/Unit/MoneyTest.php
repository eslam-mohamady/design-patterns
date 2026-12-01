<?php

namespace Tests\Unit;

use App\Domain\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_math_and_format(): void
    {
        $m = Money::fromCents(10000)->times(3)->subtract(Money::fromCents(500));
        $this->assertSame(29500, $m->cents);
        $this->assertSame('295.00 EGP', $m->format());
        $this->assertSame(1500, Money::fromCents(10000)->percent(15)->cents);
    }

    public function test_negative_money_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Money::fromCents(-1);
    }

    public function test_subtract_never_goes_below_zero(): void
    {
        $this->assertSame(0, Money::fromCents(100)->subtract(Money::fromCents(500))->cents);
    }
}
