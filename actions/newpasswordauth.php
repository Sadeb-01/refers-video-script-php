<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location:../newpassword");
}
if (isset($_POST['isajax'])) {
    require_once '../includes/init.php';
    $status = updatepassword($_POST);
    if ($status === 'verify token required') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'verify token required',
        ]);
    }
    if ($status === 'all fields required') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'all fields required !',
        ]);
    }
    if ($status === 'invalid token') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'something went wrong please try later.',
        ]);
    }
    if ($status === 'verifying user query does not prepared') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'something went wrong please try later...',
        ]);
    }
    if ($status === 'passowrd and confirm does not match') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'passowrd and confirm does not match',
        ]);
    }
    if ($status === 'update password query does not preapared') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'something went wrong please try later....',
        ]);
    }
    if ($status === 'did not update passowrd something went wrong') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'did not update passowrd something went wrong..',
        ]);
    }
    if ($status === 'update token query does not prepared') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'something went wrong please try later,',
        ]);
    }
    // done 
    if ($status === 'password updated successully') {
        session_start();
        $_SESSION['logout_message'] = 'Password Updated Successfully !';
        echo json_encode([
            'success'     => 'success',
            'message'   => 'password updated successully',
            'url'       => 'login',
        ]);
    }    
}
else{
    header("location: ../index");
}
