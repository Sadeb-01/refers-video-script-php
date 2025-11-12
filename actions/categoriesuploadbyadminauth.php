<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['additionalParam'])) {
        require_once '../includes/init.php';
        $categorie_thumbnail    = $_FILES['categorie_thumbnail'];
        $categorie_mini_icon    = $_FILES['categorie_mini_icon'];
        $categorie_title        = $_POST['categorie_title'];
        $categorie_description  = $_POST['categorie_description'];

        $status = insert_cat_db($categorie_mini_icon, $categorie_thumbnail, $categorie_title, $categorie_description);

        if ($status === "successfully inserted") {
            echo json_encode([
                'success'     => "success",
                'message'   => 'Data inserted Successfully',
                'url'       => 'dashboard',
            ]);
        } else if ($status === "missing fields") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'missing fields',
            ]);
        } else if ($status === "something went wrong please try later") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'something went wrong please try later',
            ]);
        } else if ($status === "something went wrong please try later .") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'something went wrong please try later .',
            ]);
        } else if ($status === "Error uploading the video.") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'something went wrong please try later',
            ]);
        } else if ($status === "Error: Failed") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'something went wrong please try later',
            ]);
        } else if ($status === "File size is too large. Please upload a smaller video.") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'File size is too large. Please upload a smaller video.',
            ]);
        } else if ($status === "please login first") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'please login first',
            ]);
        } else if ($status === "The directory is not writable or does not exist.") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'The directory is not writable or does not exist.',
            ]);
        } else if ($status === "Categorie Already Exists") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'Categorie Already Exists',
            ]);
        } else if ($status === "This Action Is Disabled In Demo Mode") {
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'This Action Is Disabled In Demo Mode',
            ]);
        }
    } else {
        header("location: ../index");
    }
} else {
    header("location: ../index");
}
