<?php

namespace App\Notifications;

interface Notifier
{
    public function send(string $to, string $subject, string $body): void;
}
