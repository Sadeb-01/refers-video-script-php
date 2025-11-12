<?php
require_once(__DIR__ . '/../init.php');
require_once('vendor/autoload.php');
if (isset($_GET['login'])) {
    if (empty(FACEBOOK_APP_ID) || empty(FACEBOOK_SECRET_KEY) || empty(FACEBOOK_CALLBACK_URL)) {
        $_SESSION['logout_message'] = 'Sorry This Feature is temporary Disabled !';
        header("location: login");
    }
}
if (isset($_GET['signup'])) {
    if (empty(FACEBOOK_APP_ID) || empty(FACEBOOK_SECRET_KEY) || empty(FACEBOOK_CALLBACK_URL)) {
        $_SESSION['logout_message'] = 'Sorry This Feature is temporary Disabled !';
        header("location: register");
    }
}

$config = [

    'callback' => FACEBOOK_CALLBACK_URL, // Your callback URL for Facebook
    'providers' => [
        'Facebook' => [
            'enabled' => true,
            'keys' => [
                'id' => FACEBOOK_APP_ID,
                'secret' => FACEBOOK_SECRET_KEY,
            ],
            'scope' => 'email', // Add scopes as needed
        ],
        // Add more providers if required (Google, Twitter, etc.)
    ],
];

return $config;
