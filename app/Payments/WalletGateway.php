<?php

namespace App\Payments;

use App\Domain\Money;

final class WalletGateway implements PaymentGateway
{
    public function charge(Money $amount, string $customerEmail): PaymentResult
    {
        $hash = substr(md5($customerEmail.$amount->cents), 0, 8);

        return PaymentResult::success('WAL-'.$hash);
    }
}
