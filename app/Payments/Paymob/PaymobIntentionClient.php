<?php

namespace App\Payments\Paymob;

use App\Domain\Money;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * REAL integration with Paymob's Create Intention API (Egypt).
 * Docs:
 * https://developers.paymob.com/paymob-docs/api-reference/intention-api/create-intention
 *
 * What it does: asks Paymob for a payment "intention" and returns the
 * checkout URL. The customer then pays by card on Paymob's own page, so no
 * card number ever touches our server.
 *
 * Needs the user's own sandbox keys in .env. Without keys it refuses to run.
 * Verified so far: the endpoint is reachable and rejects a bad key with
 * HTTP 401.
 * NOT verified: a successful intention (no keys were available when this
 * was written).
 */
final class PaymobIntentionClient
{
    public function configured(): bool
    {
        return filled(config('services.paymob.secret_key'))
            && filled(config('services.paymob.integration_id'));
    }

    /** @return array{intention_id: string, checkout_url: string} */
    public function createIntention(Money $amount, string $email, string $orderRef): array
    {
        if (! $this->configured()) {
            throw new RuntimeException(
                'Paymob keys are missing. Set PAYMOB_SECRET_KEY and '
                .'PAYMOB_INTEGRATION_ID in .env.'
            );
        }

        $secret = config('services.paymob.secret_key');
        $base = rtrim(config('services.paymob.base_url'), '/');
        $url = $base.'/v1/intention/';

        $response = Http::withHeaders(['Authorization' => 'Token '.$secret])
            ->acceptJson()
            ->timeout(15)
            ->post($url, [
                'amount' => $amount->cents,
                'currency' => 'EGP',
                'payment_methods' => [(int) config('services.paymob.integration_id')],
                'items' => [[
                    'name' => 'Tickets '.$orderRef,
                    'amount' => $amount->cents,
                    'quantity' => 1,
                ]],
                'billing_data' => [
                    'first_name' => 'Customer',
                    'last_name' => 'Tazkara',
                    'email' => $email,
                    'phone_number' => '+201000000000',
                    'city' => 'Cairo',
                    'country' => 'EGY',
                    'street' => 'NA',
                    'building' => 'NA',
                    'floor' => 'NA',
                    'apartment' => 'NA',
                    'state' => 'Cairo',
                ],
                'special_reference' => $orderRef,
            ]);

        if ($response->failed() || ! $response->json('client_secret')) {
            throw new RuntimeException(
                'Paymob rejected the request (HTTP '.$response->status().').'
            );
        }

        $publicKey = urlencode((string) config('services.paymob.public_key'));
        $clientSecret = urlencode($response->json('client_secret'));

        return [
            'intention_id' => (string) $response->json('id'),
            'checkout_url' => 'https://accept.paymob.com/unifiedcheckout/'
                .'?publicKey='.$publicKey.'&clientSecret='.$clientSecret,
        ];
    }
}
