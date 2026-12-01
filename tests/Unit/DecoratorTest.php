<?php

namespace Tests\Unit;

use App\Domain\Money;
use App\Payments\CardGatewayAdapter;
use App\Payments\LoggingGateway;
use App\Payments\RetryingGateway;
use App\Payments\SimulatedCardProviderClient;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;

class DecoratorTest extends TestCase
{
    private function spyLogger(): object
    {
        return new class extends AbstractLogger
        {
            public array $lines = [];

            public function log($level, $message, array $context = []): void
            {
                $this->lines[] = [$message, $context];
            }
        };
    }

    private function flakyCard(int $failures): CardGatewayAdapter
    {
        $client = new SimulatedCardProviderClient();
        $client->failFirst = $failures;

        return new CardGatewayAdapter($client);
    }

    public function test_logging_records_amount_and_result(): void
    {
        $log = $this->spyLogger();
        $gateway = new LoggingGateway($this->flakyCard(0), $log);

        $gateway->charge(Money::fromCents(500), 'a@b.com');

        $this->assertCount(1, $log->lines);
        $this->assertSame(500, $log->lines[0][1]['amount']);
        $this->assertTrue($log->lines[0][1]['ok']);
    }

    public function test_logging_outside_retry_writes_one_line(): void
    {
        $log = $this->spyLogger();
        $retry = new RetryingGateway($this->flakyCard(2), 3);

        (new LoggingGateway($retry, $log))->charge(Money::fromCents(500), 'a@b.com');

        $this->assertCount(1, $log->lines);
    }

    public function test_logging_inside_retry_writes_a_line_per_attempt(): void
    {
        $log = $this->spyLogger();
        $logged = new LoggingGateway($this->flakyCard(2), $log);

        (new RetryingGateway($logged, 3))->charge(Money::fromCents(500), 'a@b.com');

        $this->assertCount(3, $log->lines);
    }
}
