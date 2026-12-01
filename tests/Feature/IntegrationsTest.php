<?php

namespace Tests\Feature;

use App\Domain\Money;
use App\Payments\Paymob\PaymobIntentionClient;
use App\Tickets\QrServerProvider;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** These use Http::fake(): they test OUR request/response handling, not the real services. */
class IntegrationsTest extends TestCase
{
    public function test_paymob_refuses_without_keys(): void
    {
        config(['services.paymob.secret_key' => null]);
        $this->expectExceptionMessage('Paymob keys are missing');
        (new PaymobIntentionClient())->createIntention(Money::fromCents(100), 'a@b.com', 'o1');
    }

    public function test_paymob_request_shape_with_faked_response(): void
    {
        config(['services.paymob.secret_key' => 'sk_test_x', 'services.paymob.integration_id' => '123', 'services.paymob.public_key' => 'pk_test_x']);
        Http::fake(['accept.paymob.com/*' => Http::response(['id' => 77, 'client_secret' => 'cs_abc'], 201)]);

        $r = (new PaymobIntentionClient())->createIntention(Money::fromCents(18000), 'a@b.com', 'o1');

        $this->assertSame('77', $r['intention_id']);
        $this->assertStringContainsString('clientSecret=cs_abc', $r['checkout_url']);
        Http::assertSent(fn ($req) => $req->hasHeader('Authorization', 'Token sk_test_x')
            && $req['amount'] === 18000 && $req['currency'] === 'EGP' && $req['payment_methods'] === [123]);
    }

    public function test_paymob_error_is_reported(): void
    {
        config(['services.paymob.secret_key' => 'bad', 'services.paymob.integration_id' => '1']);
        Http::fake(['*' => Http::response(['detail' => 'no'], 401)]);
        $this->expectExceptionMessage('HTTP 401');
        (new PaymobIntentionClient())->createIntention(Money::fromCents(100), 'a@b.com', 'o1');
    }

    public function test_qr_provider_with_faked_response(): void
    {
        Http::fake(['*' => Http::response('PNGDATA', 200, ['Content-Type' => 'image/png'])]);
        $this->assertSame('PNGDATA', (new QrServerProvider())->png('DEMO-ORDER-1'));
    }

    public function test_qr_provider_refuses_non_demo_payloads(): void
    {
        Http::fake();
        $this->expectException(\InvalidArgumentException::class);
        (new QrServerProvider())->png('real-ticket-code-123');
    }

    /** REAL network calls. Run with: LIVE=1 php artisan test --filter live */
    public function test_live_qr_service_returns_a_real_png(): void
    {
        if (! getenv('LIVE')) {
            $this->markTestSkipped('Set LIVE=1 to call the real QR service.');
        }
        $png = (new QrServerProvider())->png('DEMO-TAZKARA-1', 120);
        $this->assertSame("\x89PNG", substr($png, 0, 4));
    }

    public function test_live_paymob_rejects_a_bad_key(): void
    {
        if (! getenv('LIVE')) {
            $this->markTestSkipped('Set LIVE=1 to call the real Paymob endpoint.');
        }
        config(['services.paymob.secret_key' => 'invalid_demo_key', 'services.paymob.integration_id' => '1']);
        $this->expectExceptionMessage('HTTP 401');
        (new PaymobIntentionClient())->createIntention(Money::fromCents(100), 'a@b.com', 'o1');
    }
}
