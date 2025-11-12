<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../videosmanagement");
} else {
    if (isset($_POST['additionalParam'])) {
        require_once '../includes/init.php';
        $updating_status = updatingvidoesdata($_POST);
        $connection = connect();
        if ($updating_status == 'missing fields') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'all fields required',
            ]);
        } else if ($updating_status == 'an error occured') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Something went wrong please try later',
            ]);
        } else if ($updating_status == 'no user found in the database') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'no record found in the database',
            ]);
        } else if ($updating_status == 'This Action Is Disabled In Demo Mode') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'This Action Is Disabled In Demo Mode',
            ]);
        } else if ($updating_status == 'please login first') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'You are not logged in please login first',
            ]);
        } else if ($updating_status == 'data inserted succesfully') {
            $video_id = $_POST['videoid'];
            $generatedHtml = generateVideoTableRow($video_id);

            echo json_encode([
                'success'     => 'success',
                'message'   => 'data inserted succesfully',
                'data'  => $generatedHtml,
            ]);
        }
    } else {
        header("location: ../index");
    }
}
