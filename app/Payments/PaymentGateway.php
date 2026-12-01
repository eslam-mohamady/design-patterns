<?php

namespace App\Payments;

use App\Domain\Money;

interface PaymentGateway
{
    public function charge(Money $amount, string $customerEmail): PaymentResult;
}
