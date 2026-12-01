<?php

namespace App\Tickets;

/**
 * PROXY (caching proxy): same interface as the real provider, but it keeps
 * the answers it already got, so the real provider is called once per
 * distinct request. The cache lives inside this object only, so it is gone
 * when the PHP process ends.
 */
final class CachingQrProvider implements QrCodeProvider
{
    /** @var array<string, string> */
    private array $cache = [];

    public function __construct(private QrCodeProvider $real) {}

    public function png(string $data, int $size = 150): string
    {
        $key = $size.'|'.$data;

        return $this->cache[$key] ??= $this->real->png($data, $size);
    }
}
