<?php

namespace Tests\Unit;

use App\Orders\InMemoryOrderRepository;
use App\Orders\State\InvalidTransition;
use PHPUnit\Framework\TestCase;

class InMemoryOrderRepositoryTest extends TestCase
{
    private function attrs(string $email = 'a@b.com'): array
    {
        return ['customer_email' => $email, 'status' => 'pending'];
    }

    public function test_create_then_find(): void
    {
        $repo = new InMemoryOrderRepository();
        $order = $repo->create($this->attrs());

        $this->assertSame(1, $order->id);
        $this->assertSame($order, $repo->find(1));
        $this->assertNull($repo->find(99));
    }

    public function test_for_email_returns_newest_first(): void
    {
        $repo = new InMemoryOrderRepository();
        $repo->create($this->attrs('a@b.com'));
        $repo->create($this->attrs('x@y.com'));
        $repo->create($this->attrs('a@b.com'));

        $this->assertSame([3, 1], $repo->forEmail('a@b.com')->pluck('id')->all());
    }

    public function test_it_enforces_the_same_state_rules(): void
    {
        $repo = new InMemoryOrderRepository();
        $order = $repo->changeStatus($repo->create($this->attrs()), 'paid');

        $this->assertSame('paid', $order->status);
        $this->expectException(InvalidTransition::class);
        $repo->changeStatus($order, 'pending');
    }
}
