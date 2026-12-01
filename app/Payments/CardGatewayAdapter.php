<?php

namespace App\Payments;

use App\Domain\Money;

/** ADAPTER: makes the provider's client look like our PaymentGateway. */
final class CardGatewayAdapter implements PaymentGateway
{
    public function __construct(private SimulatedCardProviderClient $client) {}

    public function charge(Money $amount, string $customerEmail): PaymentResult
    {
        $response = $this->client->createPayment($amount->cents / 100, $customerEmail);

        return $response['status'] === 'approved'
            ? PaymentResult::success($response['id'])
            : PaymentResult::failure('FAILED', (string) $response['message']);
    }
}
