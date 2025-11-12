<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../index");
} else {
    if (isset($_POST['additionalParam'])) {
        require_once '../includes/init.php';
        $status = insertvideosettingsintodb($_POST);

        if ($status === 'missing Fields') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'missing fields',
            ]);
        } else if ($status === 'sonething went wrong please try later') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'sonething went wrong please try later',
            ]);
        } else if ($status === 'sonething went wrong please try later...') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'sonething went wrong please try later...',
            ]);
        } else if ($status === 'successfully inserted') {
            echo json_encode([
                'success'     => 'success',
                'message'   => 'successfully inserted',
            ]);
        } else if ($status === 'updated succesfully') {
            echo json_encode([
                'success'     => 'success',
                'message'   => 'updated succesfully',
            ]);
        } else if ($status === 'This Action Is Disabled In Demo Mode') {
            echo json_encode([
                'Error'     => 'Error',
                'message'   => 'This Action Is Disabled In Demo Mode',
            ]);
        } else if ($status === 'please login first') {
            echo json_encode([
                'Error'     => 'Error',
                'message'   => 'You are not loggedin please login first',
            ]);
        }
    } else {
        header("location: ../index");
    }
}
