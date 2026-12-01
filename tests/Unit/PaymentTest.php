<?php

namespace Tests\Unit;

use App\Domain\Money;
use App\Payments\{CardGatewayAdapter, SimulatedCardProviderClient, PaymentGatewayFactory, RetryingGateway};
use Psr\Log\NullLogger;
use PHPUnit\Framework\TestCase;

class PaymentTest extends TestCase
{
    public function test_adapter_converts_cents_and_response(): void
    {
        $r = (new CardGatewayAdapter(new SimulatedCardProviderClient()))->charge(Money::fromCents(12345), 'a@b.com');
        $this->assertTrue($r->ok);
        $this->assertStringStartsWith('CARD-', $r->reference);
    }

    public function test_retry_decorator_recovers_from_two_failures(): void
    {
        $client = new SimulatedCardProviderClient();
        $client->failFirst = 2;
        $gw = new RetryingGateway(new CardGatewayAdapter($client), 3);
        $this->assertTrue($gw->charge(Money::fromCents(100), 'a@b.com')->ok);
        $this->assertSame(3, $client->calls);
    }

    public function test_retry_decorator_gives_up(): void
    {
        $client = new SimulatedCardProviderClient();
        $client->failFirst = 5;
        $r = (new RetryingGateway(new CardGatewayAdapter($client), 3))->charge(Money::fromCents(100), 'a@b.com');
        $this->assertFalse($r->ok);
        $this->assertSame(3, $client->calls);
    }

    public function test_factory_builds_each_method_and_rejects_unknown(): void
    {
        $f = new PaymentGatewayFactory(new SimulatedCardProviderClient(), new NullLogger());
        foreach (['card' => 'CARD-', 'wallet' => 'WAL-', 'cash' => 'CASH-'] as $method => $prefix) {
            $this->assertStringStartsWith($prefix, $f->make($method)->charge(Money::fromCents(100), 'a@b.com')->reference);
        }
        $this->expectException(\InvalidArgumentException::class);
        $f->make('bitcoin');
    }
}
