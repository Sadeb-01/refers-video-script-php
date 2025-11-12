<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../codeverifcation");
} else {
    if (isset($_POST['isajax'])) {
        require_once '../includes/init.php';
        $status = codeverification($_POST['verification_code']);

        if ($status === true) {
            echo json_encode([
                'success'     => 'success',
                'message'   => 'Verified please wait ...',
                'url'       => 'newpassword?token=' . $_SESSION['verify_token'] . ''
            ]);
        }
        if ($status === 'invalid code') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Please enter correct code !',
            ]);
        }

        if ($status === 'invalid acitivity') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Something went wrong please try later',
            ]);
        }
        if ($status === 'missing fields') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'All fields required !',
            ]);
        }
    } else {
        header("location: index");
    }
}
