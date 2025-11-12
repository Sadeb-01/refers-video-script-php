<?php
require_once '../includes/init.php';
// Assuming it's a POST request

// Check if the request method is POST
// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data as a string
    $json = file_get_contents('php://input');

    // Decode the JSON string into a PHP object
    $data = json_decode($json);

    // Check if the JSON decoding was successful
    if (json_last_error() === JSON_ERROR_NONE) {
        // Access the user_id from the received JSON data
        if (isset($data->action) || isset($data->videoid)) {
            $action = $data->action;
            $videoid = $data->videoid;

            // Now you can use $user_id in your PHP script
            // For example, perform database operations or any other logic
            $status = updateactiondb($action, $videoid);
            if($status == 'missing fields'){
                echo json_encode([
                    'Error' => 'Error',
                    'message' => 'missing fields',
                ]);
            }
            else if($status == 'delete dislike succesfully'){
                echo json_encode([
                    'success' => 'success',
                    'message' => 'delete dislike succesfully',
                ]);
            }
            else if($status == 'Please Login First'){
                echo json_encode([
                    'Error_location' => 'Error',
                    'message' => 'Please Login First',
                    'url'       => 'login',
                ]);
            }
            else if($status == 'like updated successfully'){
                echo json_encode([
                    'success' => 'success',
                    'message' => 'like updated successfully',
                ]);
            }
            else if($status == 'liked succesfully'){
                echo json_encode([
                    'success' => 'success',
                    'message' => 'liked succesfully',
                ]);
            }
            else if($status == 'delete like succesfully'){
                echo json_encode([
                    'success' => 'success',
                    'message' => 'delete like succesfully',
                ]);
            }
            else if($status == 'dislike updated successfully'){
                echo json_encode([
                    'success' => 'success',
                    'message' => 'dislike updated successfully',
                ]);
            }
            else if($status == 'disliked succesfully'){
                echo json_encode([
                    'success' => 'success',
                    'message' => 'disliked succesfully',
                ]);
            }
            else if($status == 'something went wrong please try later'){
                echo json_encode([
                    'Error' => 'Error',
                    'message' => 'something went wrong please try later',
                ]);
            }
           
        } else {
            // Handle missing user_id
            http_response_code(400); // Bad Request
            echo json_encode(['error' => 'Missing or invalid user_id']);
        }
    } else {
        // Handle JSON decoding error
        http_response_code(400); // Bad Request
        echo json_encode(['error' => 'Invalid JSON data']);
    }
}else {
    header("location: ../index");
}
