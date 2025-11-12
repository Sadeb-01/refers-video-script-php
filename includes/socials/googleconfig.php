<?php
require_once(__DIR__.'/../init.php');
require_once('vendor/autoload.php');
if (isset($_GET['login'])) {
    if (empty(GOOGLE_CLIENT_KEY) || empty(GOOGLE_SECRET_KEY) || empty(GOOGLE_CALLBACK_URL)) {
        $_SESSION['logout_message'] = 'Sorry This Feature is temporary Disabled !';
        header("location: login");
    }
}
if (isset($_GET['signup'])) {
    if (empty(GOOGLE_CLIENT_KEY) || empty(GOOGLE_SECRET_KEY) || empty(GOOGLE_CALLBACK_URL)) {
        $_SESSION['logout_message'] = 'Sorry This Feature is temporary Disabled !';
        header("location: register");
    }
}

$config = [
    'callback' => GOOGLE_CALLBACK_URL, // Your callback URL
    'providers' => [
        'Google' => [
            'enabled' => true,
            'keys' => [
                'id' => GOOGLE_CLIENT_KEY,
                'secret' => GOOGLE_SECRET_KEY,
            ],
            'scope' => 'email profile', // Add scopes as needed
        ],
        // Add more providers if required (Facebook, Twitter, etc.)
    ],
];

return $config;
