<?php
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("location: ../login");
}
if (isset($_POST['isajax'])) {
    require_once '../includes/init.php';
    $checkingexistemail = checkingemail($_POST['email']);

    if ($checkingexistemail == 'done') {
        echo json_encode([
            'success'   => 'success',
            'message'   => 'We emailed you a verification code',
            'url'       => 'codeverifcation',
        ]);
    } else if ($checkingexistemail === 'email does not exist in the database') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'Email Does Not Exists',
        ]);
    } else if ($checkingexistemail === 'missing fields') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'All Fields Required !',
        ]);
    } else if ($checkingexistemail === 'something went wrong !') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'Something Went Wrong Please Try Later ...',
        ]);
    } else if ($checkingexistemail === 'update token query does not prepared') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'Something Went Wrong Please Try Later ...',
        ]);
    } else if ($checkingexistemail === 'something went wrong please try later') {
        echo json_encode([
            'location-error'     => 'error',
            'message'   => 'Something Went Wrong Please Try Later ...',
            'url'       => '../../login',
        ]);
    } else if ($checkingexistemail === 'check query does not prepared') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'Something Went Wrong Please Try Later ...',

        ]);
    } else if ($checkingexistemail === 'Sorry, This Action Is Disabled.') {
        echo json_encode([
            'error'     => 'error',
            'message'   => 'Sorry, This Action Is Disabled.',

        ]);
    }
}
else{
    header("location: index");
}