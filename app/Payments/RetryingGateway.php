<?php

namespace App\Payments;

use App\Domain\Money;

/** DECORATOR: same interface, adds retries around another gateway. */
final class RetryingGateway implements PaymentGateway
{
    public function __construct(
        private PaymentGateway $inner,
        private int $attempts = 3,
    ) {}

    public function charge(Money $amount, string $customerEmail): PaymentResult
    {
        $result = null;
        for ($i = 1; $i <= $this->attempts; $i++) {
            $result = $this->inner->charge($amount, $customerEmail);
            if ($result->ok) {
                return $result;
            }
        }

        return $result;
    }
}
