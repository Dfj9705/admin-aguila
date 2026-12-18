<?php

return [
    'recipient' => env('EMAIL_TO_ADDRESS'),
    'key' => env('RECAPTCHA_SITE_KEY'),
    'secret' => env('RECAPTCHA_SECRET_KEY'),
];
