<?php

namespace App\Tickets;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * REAL integration: the free public QR API at api.qrserver.com
 * (no key, no account).
 * ADAPTER pattern: our QrCodeProvider interface on top of someone else's
 * URL-based API.
 * PRIVACY: the data you pass is sent to a third-party server. In this course
 * only demonstration payloads that start with "DEMO-" are allowed, never a
 * real ticket code, order id, email or anything redeemable. A real product
 * would generate QR codes locally.
 * Verified live with a real HTTP call (see
 * tests/Feature/LiveIntegrationsTest.php, opt-in).
 */
final class QrServerProvider implements QrCodeProvider
{
    public function png(string $data, int $size = 150): string
    {
        if (! str_starts_with($data, 'DEMO-')) {
            throw new \InvalidArgumentException(
                'Only DEMO- payloads may be sent to the external QR service.'
            );
        }
        $base = rtrim(config('services.qr.base_url'), '/');
        $response = Http::timeout(15)->get($base.'/v1/create-qr-code/', [
            'size' => "{$size}x{$size}",
            'data' => $data,
            'format' => 'png',
        ]);
        $isPng = str_starts_with($response->header('Content-Type'), 'image/png');
        if ($response->failed() || ! $isPng) {
            throw new RuntimeException(
                'QR service failed (HTTP '.$response->status().').'
            );
        }

        return $response->body();
    }
}
