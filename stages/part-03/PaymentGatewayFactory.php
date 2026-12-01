<?php

namespace App\Payments;

use InvalidArgumentException;

/** FACTORY (part 3 version): turns a payment method name into a gateway object. */
final class PaymentGatewayFactory
{
    public function make(string $method): PaymentGateway
    {
        return match ($method) {
            'card' => new SimulatedCardGateway(),
            'wallet' => new WalletGateway(),
            'cash' => new CashGateway(),
            default => throw new InvalidArgumentException(
                "Unknown payment method: {$method}"
            ),
        };
    }
}
