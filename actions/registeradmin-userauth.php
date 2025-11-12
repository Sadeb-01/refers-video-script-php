<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../register");
}
if (isset($_POST['additionalParam'])) {
    require_once '../includes/init.php';
    $connection  =  connect();
    $status      =  reg_admin_user_validation($_POST);    
    if ($status === 'missing fields') {
        echo json_encode([
            'error' => 'error',
            'message' => 'All fields Required !',
        ]);
    }
    
    if ($status === 'Email Already Exists') {
        echo json_encode([
            'error' => 'error',
            'message' => 'Email Already Exists',
        ]);
    }
    
    if ($status === 'query does not prepared') {
        echo json_encode([
            'error' => 'error',
            'message' => 'something went wrong try later',
        ]);
    }
    
    if ($status === 'data not inserted') {
        echo json_encode([
            'error' => 'error',
            'message' => 'Account does not created, please try later !',
        ]);
    }
    
    if ($status === 'insert query does not prepared') {
        echo json_encode([
            'error' => 'error',
            'message' => 'something went wrong try later',
        ]);
    }
    
    if ($status === 'password does not match') {
        echo json_encode([
            'error' => 'error',
            'message' => 'password and confirm password does not match',
        ]);
    }
    if ($status === 'account created succesfully') {
        echo json_encode([
            'success' => 'success',
            'message' => 'Account created successfully you can login now',
        ]);
    }
    if ($status === 'This Action Is Disabled In Demo Mode') {
        echo json_encode([
            'success' => 'success',
            'message' => 'This Action Is Disabled In Demo Mode',
        ]);
    }
    if ($status === 'please login first') {
        echo json_encode([
            'error' => 'error',
            'message' => 'You are not logged in please login first',
        ]);
    }
    
}
else{
    header("location: ../index");
}
