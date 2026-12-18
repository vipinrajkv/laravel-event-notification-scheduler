<?php

namespace App\Contracts;

interface NotificationChannelInterface
{
    public function send(string $recipient, string $message): void;
}
