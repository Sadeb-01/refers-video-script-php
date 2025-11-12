<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    if (isset($_POST['additionalParam'])) {
        require_once '../includes/init.php';
        $video_thumbnail    = $_FILES['video_thumbnail'];
        $video_title        = $_POST['video_title'];
        $video_description  = $_POST['video_description'];
        $category           = $_POST['category_id'];
        $videofile          = $_FILES['uploadvideo'];
        $duration          = $_POST['duration'];
        $status = postdb_videos($videofile, $video_thumbnail,$video_title, $video_description, $duration, $category);
    
        if($status === "successfully inserted"){
            echo json_encode([
                'success'     => "success",
                'message'   => 'Data inserted Successfully',
                'url'       => 'index',
            ]);
        }
        else if($status === "missing fields"){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'missing fields',
            ]);
        }
        else if($status === "something went wrong please try later"){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'something went wrong please try later',
            ]);
        }
        else if($status === "something went wrong please try later ."){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'something went wrong please try later .',
            ]);
        }
        else if($status === "Error uploading the video."){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'something went wrong please try later',
            ]);
        }
        else if($status === "Error: Failed"){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'Sorry! Please try again later and ensure all fields are filled.',
            ]);
        }
        else if($status === "File size is too large. Please upload a smaller video."){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'File size is too large. Please upload a smaller video.',
            ]);
        }
        else if($status === "please login first"){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'please login first',
            ]);
        }
        else if($status === "The directory is not writable or does not exist."){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'The directory is not writable or does not exist.',
            ]);
        }
        else if($status === "Sorry This Action Is Temporary Disable !"){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'Sorry This Action Is Temporary Disable !',
            ]);
        }
        else if($status === "This Action Is Disabled In Demo Mode"){
            echo json_encode([
                'Error'     => "Error",
                'message'   => 'This Action Is Disabled In Demo Mode',
            ]);
        }
    }
    else{
        header("location: ../index");
    }
   
}
else{
    header("location: ../index");
}

?>