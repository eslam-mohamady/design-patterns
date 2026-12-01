<?php

namespace Tests\Unit;

use App\Domain\Money;
use App\Payments\CardGatewayAdapter;
use App\Payments\SimulatedCardProviderClient;
use PHPUnit\Framework\TestCase;

class CardGatewayAdapterTest extends TestCase
{
    public function test_adapter_converts_cents_to_pounds(): void
    {
        $client = new SimulatedCardProviderClient();
        $adapter = new CardGatewayAdapter($client);

        $adapter->charge(Money::fromCents(12345), 'a@b.com');

        $this->assertSame(123.45, $client->lastPounds);
    }

    public function test_adapter_maps_approved_to_success(): void
    {
        $adapter = new CardGatewayAdapter(new SimulatedCardProviderClient());

        $result = $adapter->charge(Money::fromCents(100), 'a@b.com');

        $this->assertTrue($result->ok);
        $this->assertStringStartsWith('CARD-', $result->reference);
    }

    public function test_adapter_maps_provider_error_to_failure(): void
    {
        $client = new SimulatedCardProviderClient();
        $client->failFirst = 1;

        $result = (new CardGatewayAdapter($client))
            ->charge(Money::fromCents(100), 'a@b.com');

        $this->assertFalse($result->ok);
        $this->assertSame('timeout', $result->error);
    }
}
