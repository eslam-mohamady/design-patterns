<?php

namespace Tests\Feature;

use App\Models\{Event, Order};
use App\Notifications\Notifier;
use App\Orders\{EloquentOrderRepository, OrderBuilder};
use App\Orders\State\InvalidTransition;
use App\Reports\SalesReport;
use App\Facades\Tickets;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private function event(array $o = []): Event
    {
        return Event::create($o + ['name' => 'Cairo Jazz', 'price_cents' => 10000, 'capacity' => 20, 'sold' => 0, 'starts_on' => now()->addDays(10)]);
    }

    private function placeOrder(array $o = [], ?Event $e = null)
    {
        $e ??= $this->event();

        return $this->postJson('/orders', $o + ['event_id' => $e->id, 'email' => 'sara@example.com', 'quantity' => 2, 'payment_method' => 'card']);
    }

    public function test_happy_path_creates_paid_order_updates_sales_and_notifies(): void
    {
        $e = $this->event();
        $this->placeOrder(['quantity' => 2, 'coupon' => 'SAVE10'], $e)->assertCreated()
            ->assertJsonPath('status', 'paid')->assertJsonPath('subtotal_cents', 20000)
            ->assertJsonPath('discount_cents', 2000)->assertJsonPath('total_cents', 18000);

        $this->assertSame(2, $e->fresh()->sold);
        $sent = app(Notifier::class)->sent;
        $this->assertCount(1, $sent);
        $this->assertSame('sara@example.com', $sent[0]['to']);
    }

    public function test_rejects_too_many_tickets(): void
    {
        $this->placeOrder(['quantity' => 11])->assertStatus(422)->assertJsonPath('error', 'You can order between 1 and 10 tickets.');
        $this->assertSame(0, Order::count());
    }

    public function test_rejects_sold_out_event(): void
    {
        $e = $this->event(['capacity' => 3, 'sold' => 2]);
        $this->placeOrder(['quantity' => 2], $e)->assertStatus(422)->assertJsonPath('error', 'Not enough tickets left.');
    }

    public function test_rejects_bad_email(): void
    {
        $this->placeOrder(['email' => 'not-an-email'])->assertStatus(422)->assertJsonPath('error', 'The email address is not valid.');
    }

    public function test_card_failure_creates_no_order(): void
    {
        $client = $this->app->make(\App\Payments\SimulatedCardProviderClient::class);
        $client->failFirst = 99;
        $this->placeOrder()->assertStatus(422);
        $this->assertSame(0, Order::count());
        $this->assertSame(3, $client->calls);
    }

    public function test_cash_and_wallet_work_without_the_card_client(): void
    {
        $this->placeOrder(['payment_method' => 'wallet'])->assertCreated();
        $this->placeOrder(['payment_method' => 'cash'])->assertCreated();
        $this->assertSame(0, $this->app->make(\App\Payments\SimulatedCardProviderClient::class)->calls);
    }

    public function test_unknown_payment_method_fails_validation(): void
    {
        $this->placeOrder(['payment_method' => 'bitcoin'])->assertStatus(422);
    }

    public function test_facade_places_an_order(): void
    {
        $draft = (new OrderBuilder())->forEvent($this->event())->byCustomer('a@b.com')->tickets(1)->payWith('cash')->build();
        $this->assertSame('paid', Tickets::order($draft)->status);
    }

    public function test_builder_requires_event_and_email(): void
    {
        $this->expectException(\LogicException::class);
        (new OrderBuilder())->tickets(1)->build();
    }

    public function test_repository_enforces_state_machine(): void
    {
        $repo = new EloquentOrderRepository();
        $this->placeOrder()->assertCreated();
        $order = Order::first();
        $this->assertSame('refunded', $repo->changeStatus($order, 'refunded')->status);
        $this->expectException(InvalidTransition::class);
        $repo->changeStatus($order->fresh(), 'paid');
    }

    public function test_sales_report_template(): void
    {
        $this->placeOrder(['quantity' => 1])->assertCreated();
        $text = (new SalesReport())->render();
        $this->assertStringContainsString('Sales report', $text);
        $this->assertStringContainsString('sara@example.com 100.00 EGP', $text);
        $this->assertStringContainsString('Total: 100.00 EGP', $text);
    }
}
