<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
  if (isset($_POST['isajax'])) {
    require_once '../includes/init.php';
    $website_title = $_POST['website_title'];
    $website_url = $_POST['website_url'];
    $website_logo = $_FILES['website_logo'];
    $website_favicon = $_FILES['website_favicon'];
    $setting_row_id = $_POST['column_id'];
    $site_desc = $_POST['site_desc'];
    echo settingsupdate($website_title, $website_url, $website_logo, $website_favicon, $setting_row_id, $site_desc);
  } else {
    header("location: ../panel/dashboard");
  }
} else {
  header("location: ../panel/dashboard");
}
