<?php

namespace App\Orders;

use App\Domain\Money;
use App\Models\Event;
use LogicException;

/** BUILDER: collects the pieces step by step, then build() checks them. */
final class OrderBuilder
{
    private ?Event $event = null;
    private ?string $email = null;
    private int $quantity = 1;
    private string $paymentMethod = 'card';
    private ?string $coupon = null;

    public function forEvent(Event $event): self
    {
        $this->event = $event;

        return $this;
    }

    public function byCustomer(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function tickets(int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function payWith(string $method): self
    {
        $this->paymentMethod = $method;

        return $this;
    }

    public function withCoupon(?string $coupon): self
    {
        $this->coupon = $coupon;

        return $this;
    }

    public function build(): OrderDraft
    {
        if ($this->event === null || $this->email === null) {
            throw new LogicException('An order needs an event and a customer email.');
        }
        $subtotal = $this->event->price()->times($this->quantity);

        return new OrderDraft(
            $this->event,
            $this->email,
            $this->quantity,
            $this->paymentMethod,
            $this->coupon,
            $subtotal,
            Money::zero(),
            $subtotal,
        );
    }
}
