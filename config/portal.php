<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'upload_disk' => env('PORTAL_UPLOAD_DISK', 'public'),
];
