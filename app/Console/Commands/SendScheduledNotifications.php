<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:send-scheduled-notifications')]
#[Description('Command description')]
class SendScheduledNotifications extends Command

{
    protected $signature = 'notifications:send';

    protected $description = 'Send all scheduled notifications that are due';

    public function handle(NotificationChannelResolver $resolver): int
    {
        $this->info('Starting scheduled notification processing...');

        ScheduledNotification::query()
            ->pendingAndDue()
            ->chunkById(100, function ($notifications) use ($resolver) {

                foreach ($notifications as $notification) {

                    // Claim the notification before processing it.
                    $claimed = ScheduledNotification::query()
                        ->whereKey($notification->id)
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'processing',
                            'attempts' => DB::raw('attempts + 1'),
                        ]);

                    // Another process may already have claimed it.
                    if (! $claimed) {
                        continue;
                    }

                    try {
                        // Resolve the appropriate notification strategy.
                        $channel = $resolver->resolve(
                            $notification->channel
                        );

                        // Execute the selected strategy.
                        $channel->send(
                            $notification->recipient,
                            $notification->message
                        );

                        // Mark the notification as successfully sent.
                        ScheduledNotification::query()
                            ->whereKey($notification->id)
                            ->where('status', 'processing')
                            ->update([
                                'status' => 'sent',
                                'sent_at' => now(),
                                'last_error' => null,
                            ]);

                        $this->info(
                            "Notification #{$notification->id} sent successfully."
                        );

                    } catch (Throwable $exception) {

                        // Record the failure.
                        ScheduledNotification::query()
                            ->whereKey($notification->id)
                            ->where('status', 'processing')
                            ->update([
                                'status' => 'failed',
                                'last_error' => $exception->getMessage(),
                            ]);

                        $this->error(
                            "Notification #{$notification->id} failed: "
                            . $exception->getMessage()
                        );
                    }
                }
            });

        $this->info('Notification processing completed.');

        return self::SUCCESS;
    }
}
