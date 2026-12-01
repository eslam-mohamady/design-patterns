<?php

require __DIR__.'/../../vendor/autoload.php';

use App\Models\Event;
use App\Orders\OrderBuilder;

// An Event object that is not saved to any database: we only need its price.
$event = new Event(['name' => 'Cairo Jazz', 'price_cents' => 10000]);

$draft = (new OrderBuilder())
    ->forEvent($event)
    ->byCustomer('sara@example.com')
    ->tickets(3)
    ->payWith('cash')
    ->build();

echo 'tickets  : ', $draft->quantity, PHP_EOL;
echo 'payment  : ', $draft->paymentMethod, PHP_EOL;
echo 'subtotal : ', $draft->subtotal->format(), PHP_EOL;
echo 'total    : ', $draft->total->format(), PHP_EOL;

try {
    (new OrderBuilder())->tickets(2)->build();
} catch (LogicException $e) {
    echo 'error    : ', $e->getMessage(), PHP_EOL;
}
