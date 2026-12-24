<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduledNotification extends Model
{
    protected $fillable = [
        'channel',
        'recipient',
        'message',
        'scheduled_for',
        'status',
        'sent_at',
        'attempts',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_for' => 'datetime',
            'sent_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    public function scopePendingAndDue(Builder $query): Builder
    {
        return $query
            ->where('status', 'pending')
            ->where('scheduled_for', '<=', now());
    }
}
