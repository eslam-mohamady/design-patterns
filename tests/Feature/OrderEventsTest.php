<?php

namespace Tests\Feature;

use App\Events\OrderPlaced;
use App\Facades\Tickets;
use App\Models\Event;
use App\Models\Order;
use App\Notifications\Notifier;
use App\Orders\OrderBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as Events;
use RuntimeException;
use Tests\TestCase;

class OrderEventsTest extends TestCase
{
    use RefreshDatabase;

    private function placeOrder(): Order
    {
        $event = Event::create([
            'name' => 'Cairo Jazz',
            'price_cents' => 10000,
            'capacity' => 20,
            'sold' => 0,
            'starts_on' => now()->addDays(10),
        ]);
        $draft = (new OrderBuilder())
            ->forEvent($event)
            ->byCustomer('sara@example.com')
            ->tickets(2)
            ->payWith('cash')
            ->build();

        return Tickets::order($draft);
    }

    public function test_placing_an_order_dispatches_order_placed(): void
    {
        Events::fake([OrderPlaced::class]);

        $order = $this->placeOrder();

        Events::assertDispatched(
            OrderPlaced::class,
            fn (OrderPlaced $e) => $e->order->is($order)
        );
    }

    public function test_listeners_update_sales_and_notify(): void
    {
        $order = $this->placeOrder();

        $this->assertSame(2, $order->event->fresh()->sold);
        $sent = $this->app->make(Notifier::class)->sent;
        $this->assertSame('sara@example.com', $sent[0]['to']);
    }

    public function test_a_failing_listener_rolls_the_order_back(): void
    {
        Events::listen(OrderPlaced::class, function () {
            throw new RuntimeException('listener failed');
        });

        try {
            $this->placeOrder();
            $this->fail('The listener exception should reach the caller.');
        } catch (RuntimeException $e) {
            $this->assertSame('listener failed', $e->getMessage());
        }

        $this->assertSame(0, Order::count());
    }
}
