<?php

return [
    'admin_emails' => array_values(array_filter(array_map(
        'trim', explode(',', strtolower((string) env('FILAMENT_ADMIN_EMAILS', '')))
    ))),
    'recipient' => env('EMAIL_TO_ADDRESS'),
    'key' => env('RECAPTCHA_SITE_KEY'),
    'secret' => env('RECAPTCHA_SECRET_KEY'),
];
