<?php

namespace Tests\Feature;

use App\Facades\Tickets;
use App\Models\Event;
use App\Models\Order;
use App\Orders\OrderBuilder;
use App\Orders\OrderDraft;
use App\Orders\TicketService;
use Tests\TestCase;

class FacadeTest extends TestCase
{
    public function test_facade_resolves_the_ticket_service_from_the_container(): void
    {
        $this->assertInstanceOf(TicketService::class, Tickets::getFacadeRoot());
        $this->assertSame(
            $this->app->make('tickets'),
            Tickets::getFacadeRoot()
        );
    }

    public function test_facade_can_be_swapped_for_a_fake_in_a_test(): void
    {
        $order = new Order(['status' => 'paid']);
        Tickets::swap(new class($order)
        {
            public function __construct(private Order $order) {}

            public function order(OrderDraft $draft): Order
            {
                return $this->order;
            }
        });
        $event = new Event(['price_cents' => 100]);
        $draft = (new OrderBuilder())
            ->forEvent($event)
            ->byCustomer('a@b.com')
            ->build();

        $this->assertSame($order, Tickets::order($draft));
    }
}
