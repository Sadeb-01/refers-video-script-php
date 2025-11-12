<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../register");
} else {
    if (isset($_POST['isajax'])) {
        require_once '../includes/init.php';
        $connection  =  connect();
        // calling this function for normal signup 
        $status      =  normal_user_signup_validaton($_POST);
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
            $_SESSION['logout_message'] = 'Account created successfully you can login now !';
            echo json_encode([
                'success' => 'success',
                'message' => 'Account created successfully you can login now',
                'url'     => 'login',
            ]);
        }
    } else {
        header("location: ../index");
    }
}
