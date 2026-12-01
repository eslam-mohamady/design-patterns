<?php

namespace App\Orders\State;

final class RefundedState extends OrderState
{
    public function name(): string { return 'refunded'; }
    public function allowed(): array { return []; }
}
