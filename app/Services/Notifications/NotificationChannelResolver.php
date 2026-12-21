
<?php

namespace App\Services\Notifications;

use App\Contracts\NotificationChannelInterface;
use InvalidArgumentException;
use LogicException;

class NotificationChannelResolver
{
    public function resolve(string $channel): NotificationChannelInterface
    {
        // Step 1: Get channel mappings from configuration
        $channels = config('notification.channels', []);

        // Step 2: Find the class for the requested channel
        $channelClass = $channels[$channel] ?? null;

        if (! is_string($channelClass)) {
            throw new InvalidArgumentException(
                "Unsupported notification channel: {$channel}"
            );
        }

        // Step 3: Verify that the class exists
        if (! class_exists($channelClass)) {
            throw new LogicException(
                "Notification class does not exist: {$channelClass}"
            );
        }

        // Step 4: Verify that the class implements our interface
        if (! is_subclass_of($channelClass, NotificationChannelInterface::class)) {
            throw new LogicException(
                "{$channelClass} must implement NotificationChannelInterface."
            );
        }

        // Step 5: Ask Laravel's Service Container to create the object
        return app($channelClass);
    }
}
