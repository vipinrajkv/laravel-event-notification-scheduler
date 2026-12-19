<?php

namespace App\Services\Notifications;

use App\Contracts\NotificationChannelInterface;
use Illuminate\Support\Facades\Log;

class EmailNotification implements NotificationChannelInterface
{
    public function send(string $recipient, string $message): void
    {
        Log::info('Email notification sent', [
            'recipient' => $recipient,
            'message' => $message,
        ]);
    }
}
