<?php

namespace App\Domain;

use InvalidArgumentException;

final class Money
{
    private function __construct(public readonly int $cents)
    {
        if ($cents < 0) {
            throw new InvalidArgumentException('Money cannot be negative.');
        }
    }

    public static function fromCents(int $cents): self
    {
        return new self($cents);
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public function add(Money $other): self
    {
        return new self($this->cents + $other->cents);
    }

    public function subtract(Money $other): self
    {
        return new self(max(0, $this->cents - $other->cents));
    }

    public function times(int $n): self
    {
        return new self($this->cents * $n);
    }

    public function percent(int $p): self
    {
        return new self(intdiv($this->cents * $p, 100));
    }

    public function equals(Money $other): bool
    {
        return $this->cents === $other->cents;
    }

    public function format(): string
    {
        return number_format($this->cents / 100, 2).' EGP';
    }
}
