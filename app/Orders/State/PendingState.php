<?php

namespace App\Orders\State;

final class PendingState extends OrderState
{
    public function name(): string { return 'pending'; }
    public function allowed(): array { return ['paid', 'cancelled']; }
}
