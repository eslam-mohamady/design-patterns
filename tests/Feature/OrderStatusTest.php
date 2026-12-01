<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Orders\EloquentOrderRepository;
use App\Orders\State\InvalidTransition;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    private function orderWithStatus(string $status): Order
    {
        $event = Event::create([
            'name' => 'Cairo Jazz', 'price_cents' => 10000, 'capacity' => 20,
            'sold' => 0, 'starts_on' => now()->addDays(10),
        ]);

        return (new EloquentOrderRepository())->create([
            'event_id' => $event->id, 'customer_email' => 'a@b.com',
            'quantity' => 1, 'subtotal_cents' => 10000, 'discount_cents' => 0,
            'total_cents' => 10000, 'payment_method' => 'cash', 'coupon' => null,
            'status' => $status, 'payment_reference' => 'ref-1',
        ]);
    }

    public function test_pending_can_become_paid_and_is_saved(): void
    {
        $order = $this->orderWithStatus('pending');

        (new EloquentOrderRepository())->changeStatus($order, 'paid');

        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_paid_cannot_be_cancelled_in_this_example(): void
    {
        $order = $this->orderWithStatus('paid');

        $this->expectException(InvalidTransition::class);
        (new EloquentOrderRepository())->changeStatus($order, 'cancelled');
    }

    public function test_a_refused_move_leaves_the_status_unchanged(): void
    {
        $order = $this->orderWithStatus('refunded');

        try {
            (new EloquentOrderRepository())->changeStatus($order, 'paid');
            $this->fail('Expected InvalidTransition.');
        } catch (InvalidTransition $e) {
            $this->assertSame('refunded', $order->fresh()->status);
        }
    }
}
