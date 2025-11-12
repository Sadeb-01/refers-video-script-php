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
        if (isset($data->videoid)) {
            $videoid = $data->videoid;

            // Now you can use $user_id in your PHP script
            // For example, perform database operations or any other logic
            $status = Deleting_video_function($videoid);
            if ($status == 'missing fields') {
                echo json_encode([
                    'error' => 'error',
                    'message' => 'missing fields',
                ]);
            }
            if ($status === 'video deleted successfully') {
                echo json_encode([
                    'success' => 'success',
                    'message' => 'video deleted successfully',
                    'data'    => '',
                ]);
            } else if ($status === 'an error accured') {
                echo json_encode([
                    'error' => 'error',
                    'message' => 'an error accured',
                ]);
            } else if ($status === 'no record found in the database') {
                echo json_encode([
                    'error' => 'error',
                    'message' => 'no record found in the database',
                ]);
            } 
            else if ($status === 'something went wrong please try later') {
                echo json_encode([
                    'error' => 'error',
                    'message' => 'something went wrong please try later',
                ]);
            }
            else if ($status === 'This Action Is Disabled In Demo Mode') {
                echo json_encode([
                    'error' => 'error',
                    'message' => 'This Action Is Disabled In Demo Mode',
                ]);
            }
            else if ($status === 'please login first') {
                echo json_encode([
                    'error' => 'error',
                    'message' => 'You are not logged in please login first',
                ]);
            }
            else if ($status === 'The directory is not writable or does not exist.') {
                echo json_encode([
                    'error' => 'error',
                    'message' => 'The directory is not writable or does not exist.',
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
}  else {
    header("location: ../index");
}
