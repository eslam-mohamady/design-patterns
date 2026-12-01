<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Orders\OrderBuilder;
use App\Orders\OrderDraft;
use App\Orders\Validation\EnsureQuantityIsValid;
use App\Orders\Validation\OrderRejected;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pipeline\Pipeline;
use Tests\TestCase;

class ValidationPipelineTest extends TestCase
{
    use RefreshDatabase;

    private function draft(int $qty, string $email = 'a@b.com'): OrderDraft
    {
        $event = Event::create([
            'name' => 'Cairo Jazz', 'price_cents' => 10000, 'capacity' => 5,
            'sold' => 0, 'starts_on' => now()->addDays(10),
        ]);

        return (new OrderBuilder())->forEvent($event)->byCustomer($email)
            ->tickets($qty)->payWith('cash')->build();
    }

    public function test_the_first_failing_step_stops_the_chain(): void
    {
        $trace = [];
        $spy = function ($draft, Closure $next) use (&$trace) {
            $trace[] = 'spy';

            return $next($draft);
        };

        try {
            app(Pipeline::class)->send($this->draft(11))
                ->through([EnsureQuantityIsValid::class, $spy])
                ->thenReturn();
            $this->fail('Expected a rejection.');
        } catch (OrderRejected $e) {
            $this->assertSame('You can order between 1 and 10 tickets.', $e->getMessage());
        }

        $this->assertSame([], $trace, 'The step after the failure must not run.');
    }

    public function test_steps_run_in_the_order_listed(): void
    {
        $trace = [];
        $make = function (string $name) use (&$trace) {
            return function ($draft, Closure $next) use (&$trace, $name) {
                $trace[] = $name;

                return $next($draft);
            };
        };

        app(Pipeline::class)->send($this->draft(1))
            ->through([$make('one'), $make('two'), $make('three')])
            ->thenReturn();

        $this->assertSame(['one', 'two', 'three'], $trace);
    }

    public function test_capacity_and_email_are_checked_by_the_real_action(): void
    {
        $this->expectException(OrderRejected::class);
        $this->expectExceptionMessage('Not enough tickets left.');
        app(\App\Orders\PlaceOrderAction::class)($this->draft(6));
    }

    public function test_a_bad_email_is_rejected_before_payment(): void
    {
        $this->expectException(OrderRejected::class);
        $this->expectExceptionMessage('The email address is not valid.');
        app(\App\Orders\PlaceOrderAction::class)($this->draft(1, 'nope'));
    }
}
