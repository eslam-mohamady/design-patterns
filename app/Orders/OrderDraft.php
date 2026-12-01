<?php

namespace App\Orders;

use App\Domain\Money;
use App\Models\Event;

final class OrderDraft
{
    public function __construct(
        public readonly Event $event,
        public readonly string $email,
        public readonly int $quantity,
        public readonly string $paymentMethod,
        public readonly ?string $coupon,
        public readonly Money $subtotal,
        public Money $discount,
        public Money $total,
    ) {}
}
