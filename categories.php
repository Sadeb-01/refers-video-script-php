<?php
require_once 'includes/init.php';
checkingcatarg();
$categorie_num = allcategoriesnumbers();
$categories_data = categores_data();
exits_user_or_block_status();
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
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? $settingsdata['website_fav_icon'] : "" ?>">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <link rel="stylesheet" href="assets/css/categories.css">
  <link rel="stylesheet" href="assets/css/newheader.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/home.css">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Categories Page."); ?></title>
</head>

<body>

  <?php
  // header file included here 
  include 'common/header.php';
  ?>
  <!-- header ended here  -->
  <!-- container -->
  <div class="container_categories">

    <div class="parent">

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-top-add.php"; ?>
      </div>
      <!-- banner add ended here  -->
      <?php if ( isset( $categories_data ) && !empty($categories_data)) : ?>
      <div class="categorie-title">
        <h3>Categories Listing</h3>
        <!-- You may want to check if $categories_data is set before using it -->
        <p>Admins Only: <?php echo count($categories_data); ?> Exclusive Post Categories!</p>
      </div> <!-- categorie-title  -->
      <div class="categories-container">
        <?php foreach ($categories_data as $category) : ?>
        <a href="category/<?php echo html_escape($category['categorie_url'])?>" class="a-link">
          <div class="categorie">
            <div class="categorie-data">
              <div class="image-area">
                <img src="uploads/images/<?php echo html_escape($category['cate_image'])?>" alt="">
              </div> <!-- image-ares -->
              <div class="categorie-text">
                <h3><?php echo html_escape($category['categorie_name'])?></h3>
                <p><?php echo html_escape($category['categorie_desc'])?></p>
                <span><?php echo html_escape($category['cat_timestamp'])?></span>
              </div> <!-- categorie-text -->
            </div> <!-- categorie -->
          </div>
        </a> <!-- a-link -->
        <?php endforeach; ?>
      </div> <!-- categories-container -->
      <?php else : ?>
      <div class="alert-container" id="alert_container">
        <h1 class="heading-design">No Categories Found : <span>Ask admin for category uploads...</span>!</h1>
        <p class="paragraph-design">Feature alert: Upload videos, engage your audience...</p>
      </div> <!-- alert-container -->
      <?php endif; ?>

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-footer-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

    </div> <!-- parent -->
  </div> <!-- container -->
  </div> <!-- container -->
  <!-- footer  -->
  <?php include 'common/footerscript.php'; ?>
  <script src="assets/js/search-normal-file.js"></script>
  <script src="assets/js/ajax/notificationajax.js"></script>
  <script src="assets/js/navbar.js"></script>
</body>

</html>