<?php
require_once 'config.php';
function connect()
{

    $connection = mysqli_connect(DATABASE_HOST, DATABASE_USER, DATABASE_PASS, DATABASE_NAME);

    if (!$connection) {
        die("failed to connect with db");
    }

    return $connection;
}
