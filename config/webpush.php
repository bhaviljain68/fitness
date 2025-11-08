<?php

declare(strict_types=1);

return [
    // VAPID details used to authenticate your push notifications.
    // Generate with: php artisan webpush:vapid
    'vapid' => [
        'subject' => env('VAPID_SUBJECT', 'mailto:admin@example.com'),
        'public_key' => env('VAPID_PUBLIC_KEY'),
        'private_key' => env('VAPID_PRIVATE_KEY'),
    ],

    // Default options passed to the WebPush client
    'client_options' => [
        // Default TTL (in seconds) for notifications
        'TTL' => env('WEBPUSH_TTL', 300),
    ],
];
