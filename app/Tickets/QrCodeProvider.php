<?php

namespace App\Tickets;

interface QrCodeProvider
{
    /** @return string PNG bytes */
    public function png(string $data, int $size = 150): string;
}
