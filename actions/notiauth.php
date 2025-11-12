<?php
require_once '../includes/init.php';
// Assuming it's a POST request

// Check if the request method is POST
// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Get the raw POST data as a string
  $json = file_get_contents('php://input');

  // Decode the JSON string into a PHP object
  $data = json_decode($json, true);

  // Check if the JSON decoding was successful
  if (json_last_error() === JSON_ERROR_NONE) {
    // Access the user_id from the received JSON data
    // Access the user_id from the received JSON data
    if (isset($data['userid'])) {
      $userid = $data['userid'];
      // Rest of the code...
      $status = update_notifications_status($userid);
      if ($status === "updated successfully") {
        echo json_encode(['success' => '0']);
      } else if ($status == "An error occured") {
        echo json_encode(['Error' => '0']);
      } else if ($status == "no record found in the database") {
        echo json_encode(['Error' => '0']);
      }
      // Now you can use $user_id in your PHP script
      // For example, perform database operations or any other logic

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
} else {
  header("location: ../index");
}
