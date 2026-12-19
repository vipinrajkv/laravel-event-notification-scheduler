<?php

use App\Services\Notifications\EmailNotification;
use App\Services\Notifications\SmsNotification;

return [

    'channels' => [

        'sms' => SmsNotification::class,

        'email' => EmailNotification::class,

    ],

];
