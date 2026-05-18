<?php
return [
    'property_id'      => env('GA_PROPERTY_ID'),
    'credentials_path' => env('GA_CREDENTIALS_PATH', storage_path('app/google-analytics.json')),
];
