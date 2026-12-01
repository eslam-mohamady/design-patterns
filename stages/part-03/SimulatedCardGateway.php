<?php

namespace App\Payments;

use App\Domain\Money;

/** SIMULATED: not a real card provider. Part 7 replaces it with an Adapter. */
final class SimulatedCardGateway implements PaymentGateway
{
    public function charge(Money $amount, string $customerEmail): PaymentResult
    {
        $hash = substr(md5($customerEmail.$amount->cents), 0, 8);

        return PaymentResult::success('CARD-'.$hash);
    }
}
