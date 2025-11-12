<?php
if (isset($_POST['additionalParam'])) {
    require_once '../includes/init.php';
    $status = insertcommentsintodatabase($_POST);
    
    if ($status === 'please login first') {
        echo json_encode([
            'Error' => 'Error',
            'message' => 'You are not logged in please login first',
        ]);
    } else if ($status == 'missing fields') {
        echo json_encode([
            'Error' => 'Error',
            'message' => 'All Fields Required',
        ]);
    } else if ($status == 'Data inserted succesfully') {
    
        echo json_encode([
            'success' => 'success',
            'message' => 'Your Comment Added Succesfully',
            'data' => latest_comment(),
        ]);
    } else if ($status == 'something went wrong please try later') {
        echo json_encode([
            'Error' => 'Error',
            'message' => 'something went wrong please try later',
        ]);
    }
    else if ($status == 'This Action Is Disabled In Demo Mode') {
        echo json_encode([
            'Error' => 'Error',
            'message' => 'This Action Is Disabled In Demo Mode',
        ]);
    }    
}
else{
    header("location: index");
}
