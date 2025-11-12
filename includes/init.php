<?php 
session_start();
require_once 'config.php';
require_once 'connection.php';
require_once 'helpers/functions.php';
require_once 'helpers/mailer.php';
require __DIR__.'/vendor/phpmailer/src/Exception.php';
require __DIR__.'/vendor/phpmailer/src/PHPMailer.php';
require __DIR__.'/vendor/phpmailer/src/SMTP.php';

?>