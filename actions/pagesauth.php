<?php
require_once '../includes/init.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['additionalParam'])) {
        $page_name = $_POST['page_name'];
        $page_id = $_POST['page_id'];
        $mini_heading = $_POST['mini_heading'];
        $page_url = $_POST['page_url'];
        $heading_desc = $_POST['heading_desc'];
        $main_text = $_POST['main_text'];
        $page_icon    = $_FILES['page_icon'];
        $page_status      = $_POST['page_status'];
        $page_previous_image      = $_POST['page_previous_image'];
        $status = updatepagesdb($page_name, $mini_heading, $page_url, $heading_desc, $main_text, $page_icon, $page_id, $page_status, $page_previous_image);
        if ($status == 'Data updated Successfully !') {
            echo json_encode([
                'success' => 'success',
                'message' => 'Data updated Successfully !',
            ]);
        }
        if ($status == 'missing fields') {
            echo json_encode([
                'Error' => 'Error',
                'message' => 'All Fields Required',
            ]);
        }

        if ($status == 'Something Went Wrong Please Try Later') {
            echo json_encode([
                'Error' => 'Error',
                'message' => 'Something Went Wrong Please Try Later',
            ]);
        }
        if ($status == 'Plesse login as admin first') {
            echo json_encode([
                'Error' => 'Error',
                'message' => 'Plesse login First',
            ]);
        }
        if ($status == 'This Action Is Disabled In Demo Mode') {
            echo json_encode([
                'Error' => 'Error',
                'message' => 'This Action Is Disabled In Demo Mode',
            ]);
        }
        if ($status == 'The directory is not writable or does not exist.') {
            echo json_encode([
                'Error' => 'Error',
                'message' => 'The directory is not writable or does not exist.',
            ]);
        }
    } else {
        header("location: ../index");
    }
} else {
    header("location: ../index");
}
