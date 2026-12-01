<?php

require __DIR__.'/../../vendor/autoload.php';

use App\Domain\Money;
use App\Payments\PaymentGatewayFactory;

$factory = new PaymentGatewayFactory();

foreach (['card', 'wallet', 'cash'] as $method) {
    $gateway = $factory->make($method);
    $result = $gateway->charge(Money::fromCents(18000), 'sara@example.com');
    echo str_pad($method, 7), get_class($gateway), ' => ', $result->reference, PHP_EOL;
}

try {
    $factory->make('bitcoin');
} catch (InvalidArgumentException $e) {
    echo 'error: ', $e->getMessage(), PHP_EOL;
}
