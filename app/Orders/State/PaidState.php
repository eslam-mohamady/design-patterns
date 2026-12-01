<?php

namespace App\Orders\State;

final class PaidState extends OrderState
{
    public function name(): string { return 'paid'; }
    public function allowed(): array { return ['refunded']; }
}
