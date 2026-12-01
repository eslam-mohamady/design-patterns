<?php

namespace App\Models;

use App\Domain\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price_cents', 'capacity', 'sold', 'starts_on'];
    protected $casts = ['starts_on' => 'date'];

    public function price(): Money
    {
        return Money::fromCents($this->price_cents);
    }

    public function remaining(): int
    {
        return $this->capacity - $this->sold;
    }
}
