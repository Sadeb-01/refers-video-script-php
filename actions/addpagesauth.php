<?php
require_once '../includes/init.php';
if ($_SERVER['REQUEST_METHOD'] != "POST") {
  header('location: ../');
}
if (isset($_POST['additionalParam'])) {
  $page_name = $_POST['page_name'];
  $mini_heading = $_POST['mini_heading'];
  $page_url = $_POST['page_url'];
  $heading_desc = $_POST['heading_desc'];
  $main_text = $_POST['main_text'];
  $page_icon    = $_FILES['page_icon'];
  $status = addpagesintodb($page_name, $mini_heading, $page_url, $heading_desc, $main_text, $page_icon);
  if ($status === 'missing fields') {
    echo json_encode([
      'Error' => 'Error',
      'message' => 'All fields required',
    ]);
  } else if ($status === 'This Action Is Disabled In Demo Mode') {
    echo json_encode([
      'Error' => 'Error',
      'message' => 'This Action Is Disabled In Demo Mod',
    ]);
  } else if ($status === 'Plesse login as admin first') {
    echo json_encode([
      'Error' => 'Error',
      'message' => 'Plesse login as admin first',
    ]);
  } else if ($status === 'Data inserted successfully') {
    echo json_encode([
      'success' => 'success',
      'message' => 'Data inserted successfully',
    ]);
  } else if ($status === 'Something went wrong please try later') {
    echo json_encode([
      'Error' => 'Error',
      'message' => 'Something went wrong please try later',
    ]);
  } else if ($status === 'Something went wrong please try later_') {
    echo json_encode([
      'Error' => 'Error',
      'message' => 'Something went wrong please try later...',
    ]);
  } else if ($status === 'url already exists') {
    echo json_encode([
      'Error' => 'Error',
      'message' => 'url already exists Try different url',
    ]);
  }
} else {
  header('location: ../categories');
}
