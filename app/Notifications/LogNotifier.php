<?php

namespace App\Notifications;

use Psr\Log\LoggerInterface;

final class LogNotifier implements Notifier
{
    public array $sent = [];

    public function __construct(private LoggerInterface $log) {}

    public function send(string $to, string $subject, string $body): void
    {
        $this->sent[] = compact('to', 'subject', 'body');
        $this->log->info('notify', compact('to', 'subject'));
    }
}
