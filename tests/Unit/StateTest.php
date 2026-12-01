<?php

namespace Tests\Unit;

use App\Orders\State\OrderState;
use PHPUnit\Framework\TestCase;

class StateTest extends TestCase
{
    public function test_allowed_transitions(): void
    {
        $this->assertTrue(OrderState::for('pending')->canMoveTo('paid'));
        $this->assertTrue(OrderState::for('paid')->canMoveTo('refunded'));
        $this->assertFalse(OrderState::for('paid')->canMoveTo('pending'));
        $this->assertFalse(OrderState::for('refunded')->canMoveTo('paid'));
        $this->assertSame([], OrderState::for('cancelled')->allowed());
    }
}
