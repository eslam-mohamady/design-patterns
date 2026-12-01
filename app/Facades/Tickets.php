<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/** @method static \App\Models\Order order(\App\Orders\OrderDraft $draft) */
final class Tickets extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'tickets';
    }
}
