<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../index");
} else {
    if (isset($_POST['additionalParam'])) {
        require_once '../includes/init.php';
        $connection = connect();
        $profile_image = $_FILES['profile_image'];
        $userid = $_POST['userid'];

        $status    =  updateprofileimage($profile_image, $userid);

        if ($status === 'Missing Fields') {
            echo json_encode([
                'error' => 'error',
                'message' => 'All fields Required !',
            ]);
        }

        if ($status === 'Data Updated Succesfully !') {
            echo json_encode([
                'success' => 'success',
                'message' => 'Profile Updated Succesfully !',
            ]);
        }

        if ($status === 'something went wrong please try later') {
            echo json_encode([
                'error' => 'error',
                'message' => 'something went wrong please try later',
            ]);
        }

        if ($status === 'Invalid User !') {
            echo json_encode([
                'error' => 'error',
                'message' => 'Invalid User !',
            ]);
        }
        if ($status === 'Invalid User !') {
            echo json_encode([
                'error' => 'error',
                'message' => 'Invalid User !',
            ]);
        }
        if ($status === 'please login first') {
            echo json_encode([
                'error' => 'error',
                'message' => 'please login first',
            ]);
        }
        if ($status === 'please login first') {
            echo json_encode([
                'error' => 'error',
                'message' => 'please login first',
            ]);
        }
        if ($status === 'The directory is not writable or does not exist.') {
            echo json_encode([
                'error' => 'error',
                'message' => 'something went wrong please try later',
            ]);
        }
        if ($status === 'This Action Is Disabled In Demo Mode') {
            echo json_encode([
                'error' => 'error',
                'message' => 'This Action Is Disabled In Demo Mode',
            ]);
        }
    } else {
        header("location: ../index");
    }
}
