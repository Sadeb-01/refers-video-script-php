<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../panel/categoireslising");
} else {
    if (isset($_POST['additionalParam'])) {
        require_once '../includes/init.php';
        $updating_status = updatingcategoriessdata($_POST);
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
        } else if ($updating_status == 'Categorie Already Exists') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Categorie Already Exists',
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
            // Usage example:
            $cat_id = $_POST['cat_id']; // Make sure to validate and sanitize user input
            $html = generateCategoryHTML($cat_id, $connection);
            echo json_encode([
                'success'     => 'success',
                'message'   => 'data inserted succesfully',
                'data'  => $html,
            ]);
        }
    } else {
        header('location: ../');
    }
}
