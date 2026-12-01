<?php

namespace App\Payments;

use App\Domain\Money;
use Psr\Log\LoggerInterface;

/** DECORATOR: logs every charge. */
final class LoggingGateway implements PaymentGateway
{
    public function __construct(
        private PaymentGateway $inner,
        private LoggerInterface $log,
    ) {}

    public function charge(Money $amount, string $customerEmail): PaymentResult
    {
        $result = $this->inner->charge($amount, $customerEmail);
        $this->log->info('payment', [
            'amount' => $amount->cents,
            'ok' => $result->ok,
            'ref' => $result->reference,
        ]);

        return $result;
    }
}
