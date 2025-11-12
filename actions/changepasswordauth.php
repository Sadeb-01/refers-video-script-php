<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../index");
} else {
    if (isset($_POST['isajax'])) {
        require_once '../includes/init.php';

        $status       = changepassword($_POST);
        if ($status  === 'password updated') {
            echo json_encode([
                'success'   => 'success',
                'message'   => 'password updated succesfully',
                'url'       => 'index',
            ]);
        } else if ($status === 'Missing fields') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'all fields required',
            ]);
        } else if ($status === 'password does not updated') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'password does not updated , something went wrong',
            ]);
        } else if ($status === 'update query does not prepared') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Something went wrong please try later',
            ]);
        } else if ($status === 'passowrd does not match') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'password and confirm password does not match',
            ]);
        }

        // old passowrd 
        else if ($status === 'mismatch password') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'old password does not match enter correct password',
            ]);
        } else if ($status === 'no record found in the database') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Something went wrong please try later',
            ]);
        } else if ($status === 'query does not prepared') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Something went wrong please try later',
            ]);
        }
    } else {
        header("location: index");
    }
}
