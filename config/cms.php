<?php

return [
    'company_name' => env('CMS_COMPANY_NAME', 'Real Estate CMS'),
    'email' => env('CMS_EMAIL', 'info@example.com'),
    'phone' => env('CMS_PHONE', '+1234567890'),
    'address' => env('CMS_ADDRESS', '123 Real Estate Blvd, City, Country'),
    'social' => [
        'facebook' => env('CMS_SOCIAL_FACEBOOK', '#'),
        'twitter' => env('CMS_SOCIAL_TWITTER', '#'),
        'linkedin' => env('CMS_SOCIAL_LINKEDIN', '#'),
        'instagram' => env('CMS_SOCIAL_INSTAGRAM', '#'),
        'youtube' => env('CMS_SOCIAL_YOUTUBE', '#'),
    ],
    'copyright_text' => env('CMS_COPYRIGHT_TEXT', '© ' . date('Y') . ' Real Estate CMS. All Rights Reserved.'),
    'logo' => env('CMS_LOGO', 'assets/images/logo.png'),
    'favicon' => env('CMS_FAVICON', 'assets/images/favicon.png'),
    'footer_text' => env('CMS_FOOTER_TEXT', 'Building the future, one project at a time.'),
    'map_defaults' => [
        'lat' => env('CMS_MAP_LAT', '23.8103'),
        'lng' => env('CMS_MAP_LNG', '90.4125'),
        'zoom' => env('CMS_MAP_ZOOM', '12'),
    ],
];
