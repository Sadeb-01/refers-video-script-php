<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../login");
} else {
    if (isset($_POST['isajax'])) {
        require_once '../includes/init.php';
        $connection  = connect();

        $status      = userlogin($_POST);
        if ($status === 'missing fields') {
            echo json_encode([
                'error'     =>  'ERROR',
                'message'   =>  'All Fields Required !',
            ]);
        }
        if ($status === 'query does not prepared') {
            echo json_encode([
                'error'     =>  'ERROR',
                'message'   =>  'Something went wrong try later',
            ]);
        }
        if ($status === 'No record found in the database') {
            echo json_encode([
                'error'     =>  'ERROR',
                'message'   =>  'Email does not exists',
            ]);
        }
        if ($status === 'Incorect password') {
            echo json_encode([
                'error'     =>  'ERROR',
                'message'   =>  'Incorect password',
            ]);
        }
        if ($status === 'Sorry, Your Accont Has Been Blocked !') {
            echo json_encode([
                'error'     =>  'ERROR',
                'message'   =>  'Sorry, Your Accont Has Been Blocked !',
            ]);
        }
        if ($status === 'loggedin') {
            echo json_encode([
                'success'   =>  'success',
                'message'   =>  'logging in Please wait ...',
                'url'       => 'index',
            ]);
        }
    } else {
        header("location: ../index");
    }
}
