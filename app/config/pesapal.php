<?php
return [
    'consumer_key' => env('PESAPAL_CONSUMER_KEY', 'your-consumer-key'),
    'consumer_secret' => env('PESAPAL_CONSUMER_SECRET', 'your-consumer-secret'),
    'callback_url' => env('PESAPAL_CALLBACK_URL', 'http://localhost/aropos/public'),
    'environment' => env('PESAPAL_ENV', 'sandbox'),
];
