<?php

namespace App\Payments;

use InvalidArgumentException;
use Psr\Log\LoggerInterface;

/** FACTORY: turns a payment method name into a ready gateway. */
final class PaymentGatewayFactory
{
    public function __construct(
        private SimulatedCardProviderClient $cardClient,
        private LoggerInterface $log,
    ) {}

    public function make(string $method): PaymentGateway
    {
        $gateway = match ($method) {
            'card' => new RetryingGateway(
                new CardGatewayAdapter($this->cardClient),
                3,
            ),
            'wallet' => new WalletGateway(),
            'cash' => new CashGateway(),
            default => throw new InvalidArgumentException(
                "Unknown payment method: {$method}"
            ),
        };

        return new LoggingGateway($gateway, $this->log);
    }
}
