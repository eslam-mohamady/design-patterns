<?php

require __DIR__.'/../../vendor/autoload.php';
require __DIR__.'/HandRolledCounter.php';

use App\Notifications\Notifier;
use App\Orders\OrderRepository;
use App\Payments\SimulatedCardProviderClient;

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

function yesno(bool $b): string
{
    return $b ? 'yes' : 'no';
}

// 1. The hand-written Singleton: any code can change the shared state.
HandRolledCounter::instance()->count++;
$count = HandRolledCounter::instance()->count;
echo 'hand-rolled: count seen by other code = ', $count, PHP_EOL;

// 2. Container singleton: asking twice gives the same object.
$same = $app->make(Notifier::class) === $app->make(Notifier::class);
echo 'container singleton Notifier, same object: ', yesno($same), PHP_EOL;

$client = SimulatedCardProviderClient::class;
$same = $app->make($client) === $app->make($client);
echo 'container singleton card client, same object: ', yesno($same), PHP_EOL;

// 3. Container bind: asking twice gives a new object each time.
$same = $app->make(OrderRepository::class) === $app->make(OrderRepository::class);
echo 'container bind OrderRepository, same object: ', yesno($same), PHP_EOL;
