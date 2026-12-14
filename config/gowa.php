<?php

return [
    'base_url' => env('GOWA_BASE_URL', 'https://wag.nams.my.id'),
    'api_version' => env('GOWA_API_VERSION', 'v9'),
    'device_id' => env('GOWA_DEVICE_ID', 'tanisync'),
    'basic_user' => env('GOWA_BASIC_USER', env('WA_GATEWAY_USERNAME', 'admin')),
    'basic_pass' => env('GOWA_BASIC_PASS', env('WA_GATEWAY_PASSWORD', 'admin')),
];
