<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Orders\OrderBuilder;
use LogicException;
use PHPUnit\Framework\TestCase;

class OrderBuilderTest extends TestCase
{
    private function event(): Event
    {
        return new Event(['name' => 'Cairo Jazz', 'price_cents' => 10000]);
    }

    public function test_builder_uses_defaults_for_optional_parts(): void
    {
        $draft = (new OrderBuilder())
            ->forEvent($this->event())
            ->byCustomer('a@b.com')
            ->build();

        $this->assertSame(1, $draft->quantity);
        $this->assertSame('card', $draft->paymentMethod);
        $this->assertNull($draft->coupon);
    }

    public function test_builder_computes_subtotal_from_quantity(): void
    {
        $draft = (new OrderBuilder())
            ->forEvent($this->event())
            ->byCustomer('a@b.com')
            ->tickets(3)
            ->build();

        $this->assertSame(30000, $draft->subtotal->cents);
        $this->assertSame(30000, $draft->total->cents);
    }

    public function test_builder_refuses_to_build_without_event(): void
    {
        $this->expectException(LogicException::class);
        (new OrderBuilder())->byCustomer('a@b.com')->build();
    }
}
