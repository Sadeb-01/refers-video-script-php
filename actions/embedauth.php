<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {

  if (isset($_POST['isajax'])) {
    require_once '../includes/init.php';
    echo importYouTubeVideo($_POST['embedlink']);
  } else {
    header("location: index");
  }
} else {
  header("location: index");
}
