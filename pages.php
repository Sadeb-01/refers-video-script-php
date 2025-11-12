<?php
require_once 'includes/init.php';
checkingpagestatus();
$page_info = pages_data();
exits_user_or_block_status_slug_1();
// site data 
$settingsdata = settings();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/newheader.css">
  <link rel="stylesheet" href="../assets/css/footer.css">
  <link rel="stylesheet" href="../assets/css/terms_services.css">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo isset($page_info['page_name']) ? html_escape($page_info['page_name']) : ""; ?></title>
</head>

<body>
  <?php
  // header file included here 
  include 'common/header.php';
  ?>
  <div class="container">
    <div class="container_hero">
      <div class="data">
        <div class="image-area">
          <img src="../uploads/images/<?php echo html_escape($page_info['page_img'])?>" id="image_heading">
        </div> <!-- image-area -->
        <div class="heading_data">
          <h1 class="heading"><?php echo html_escape($page_info['page_name'])?></h1>
        </div> <!-- heading_data -->
        <div class="heading_desciption">
          <p class="description"><?php echo html_escape($page_info['page_heading_desc'])?></p>
        </div>
        <!-- heading_desciption -->
      </div>
      <!-- data  -->
      <div class="desciption_parent">
        <div class="mini_heading_parent">
          <h3 class="mini_heading"><?php echo html_escape($page_info['page_mini_heading']) ?></h3>
        </div> <!-- mini_heading_parent  -->
        <div class="mini_desciption">
          <p class="description mini_one"><?php echo html_escape($page_info['page_main_text'])?></p>
        </div> <!-- mini-description  -->
      </div> <!-- desciption_parent  -->
      <div class="buttonparent">
        <a href="../index" class="link"><button id="buttondesign">Back To Home Page</button></a>
      </div> <!-- buttonparent  -->
    </div>
    <!-- container hero  -->
  </div> <!-- container  -->
  <!-- footer  -->
  <?php include 'common/footerscript.php'; ?>
  <script src="../assets/js/search-slug-file.js"></script>
  <script src="../assets/js/ajax/updatanotiajax-slug-file.js"></script>
  <script src="../assets/js/navbar.js"></script>
</body>

</html>