<?php

namespace App\Orders\State;

final class CancelledState extends OrderState
{
    public function name(): string { return 'cancelled'; }
    public function allowed(): array { return []; }
}
