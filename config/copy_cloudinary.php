<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cloudinary Credentials
    |--------------------------------------------------------------------------
    |
    | These values are pulled from your .env file. The SDK expects a
    | single "cloudinary://..." URL, but we also provide separate keys
    | in case you want to use them directly.
    |
    */

    'cloud_url' => env('CLOUDINARY_URL'), // full URL (preferred by SDK)

    'cloud' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
        'api_key'    => env('CLOUDINARY_API_KEY'),
        'api_secret' => env('CLOUDINARY_API_SECRET'),
    ],

    'upload' => [
        'secure' => true,
    ],
];
