<?php

namespace App\Payments;

final class PaymentResult
{
    public function __construct(
        public readonly bool $ok,
        public readonly string $reference,
        public readonly ?string $error = null,
    ) {}

    public static function success(string $reference): self
    {
        return new self(true, $reference);
    }

    public static function failure(string $reference, string $error): self
    {
        return new self(false, $reference, $error);
    }
}
