<?php

namespace Tests\Feature;

use App\Notifications\Notifier;
use App\Orders\OrderRepository;
use Tests\TestCase;

class ContainerTest extends TestCase
{
    public function test_singleton_returns_the_same_object(): void
    {
        $this->assertSame(
            $this->app->make(Notifier::class),
            $this->app->make(Notifier::class)
        );
    }

    public function test_bind_returns_a_new_object_each_time(): void
    {
        $this->assertNotSame(
            $this->app->make(OrderRepository::class),
            $this->app->make(OrderRepository::class)
        );
    }

    public function test_notifier_records_one_sent_message(): void
    {
        $this->app->make(Notifier::class)->send('a@b.com', 'Hi', 'Body');
        $this->assertCount(1, $this->app->make(Notifier::class)->sent);
    }
}
