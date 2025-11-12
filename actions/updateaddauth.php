<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
  if (isset($_POST['addsajax'])) {
    require_once '../includes/init.php';
    echo update_add_status($_POST);
  } else {
    header("location: ../panel/adds");
  }
} else {
  header("location: ../panel/adds");
}
