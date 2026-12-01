<?php

namespace App\Payments;

/**
 * SIMULATED / TEST DOUBLE. This is NOT a real payment provider.
 * It exists only to teach the Adapter, Decorator and Factory patterns
 * without keys or a network.
 * The real provider integration is in App\Payments\Paymob
 * (it needs the user's own sandbox keys).
 *
 * Stands in for a third-party SDK we do not control.
 * Its API does not match our PaymentGateway interface:
 * amounts are in a float of pounds, and it returns an array.
 * No network call is made here.
 */
class SimulatedCardProviderClient
{
    public int $calls = 0;
    public int $failFirst = 0;
    public ?float $lastPounds = null;

    public function createPayment(float $pounds, string $email): array
    {
        $this->calls++;
        $this->lastPounds = $pounds;
        if ($this->calls <= $this->failFirst) {
            return ['status' => 'error', 'message' => 'timeout', 'id' => null];
        }

        $id = 'CARD-'.substr(md5($email.$pounds), 0, 8);

        return ['status' => 'approved', 'id' => $id, 'message' => null];
    }
}
