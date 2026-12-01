<?php

namespace Tests\Unit;

use App\Tickets\CachingQrProvider;
use App\Tickets\QrCodeProvider;
use PHPUnit\Framework\TestCase;

class CachingQrProviderTest extends TestCase
{
    private function countingProvider(): object
    {
        return new class implements QrCodeProvider
        {
            public int $calls = 0;

            public function png(string $data, int $size = 150): string
            {
                $this->calls++;

                return "PNG:{$data}:{$size}";
            }
        };
    }

    public function test_same_request_hits_the_real_provider_once(): void
    {
        $real = $this->countingProvider();
        $proxy = new CachingQrProvider($real);

        $first = $proxy->png('DEMO-1', 150);
        $second = $proxy->png('DEMO-1', 150);

        $this->assertSame($first, $second);
        $this->assertSame(1, $real->calls);
    }

    public function test_different_data_or_size_is_a_new_request(): void
    {
        $real = $this->countingProvider();
        $proxy = new CachingQrProvider($real);

        $proxy->png('DEMO-1', 150);
        $proxy->png('DEMO-2', 150);
        $proxy->png('DEMO-1', 300);

        $this->assertSame(3, $real->calls);
    }
}
