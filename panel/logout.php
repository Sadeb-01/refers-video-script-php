<?php
require_once '../includes/init.php';
if (isset($_SESSION['loggedin'])) {
    // Your logout logic goes here

    // Set a session variable with the logout message
    session_destroy();
    session_start();
    $_SESSION['logout_message'] = 'You are logged out now!';
    header("location: ../login");
    exit();
} elseif (isset($_SESSION['HASH-C'])) {
    session_destroy();
    session_start();
    $_SESSION['logout_message'] = 'You are logged out now!';
    header("location: ../login");
    exit();
} else {
    session_destroy();
    session_start();
    $_SESSION['logout_message'] = 'You are logged out now!';
    header("location: ../login");
}
