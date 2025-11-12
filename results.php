<?php
require_once 'includes/init.php';
$showing_results_for = Showingresultsfor();
$showing_results = FetchingSearchData();
// site data 
$settingsdata = settings();
exits_user_or_block_status_slug_1();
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
  <link rel="stylesheet" href="../assets/css/search.css">
  <link rel="stylesheet" href="../assets/css/footer.css">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title>
   Showing Results For  ( <?php echo html_escape($showing_results_for); ?> )
    <?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
  </title>
</head>

<body>

  <!-- header  -->
  <?php
  // header file included here 
  include 'common/header.php';
  ?>

  <!-- main container  -->
  <div class="container" id="container" onchange="resize()">
    <div class="parent">

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-top-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

      <div class="search-title">
        <h3>Showing Results For
          <span><?php echo html_escape($showing_results_for)?></span>
        </h3>
      </div>
      <!-- videos container  -->

      <?php if ( isset( $showing_results ) && !empty($showing_results)) : ?>
      <div class="videos-container">
        <?php foreach ($showing_results as $showing_result) {
            $results = $showing_result['searcheddata'];
            $video_title_edit = $showing_result['video_title_edit'];
            $userdata = $showing_result['userdata'];
            $video_desc_edit = $showing_result['video_desc_edit']; ?>
        <a href="../watch/<?php echo html_escape($results['watch_id'])?>/<?php echo html_escape($results['video_url'])?>" class="a-link">
          <div class="vidoes">
            <div class="thumbail-area">
              <p class="video-duration-tagg">
                <?php echo isset( $results['duration'] ) && $results['duration'] != "00:00" ? html_escape($results['duration']) : "YT Live or recorded"; ?></p>
              <img src="../uploads/images/<?php echo html_escape($results['video_thumbnail'])?>">
            </div> <!-- thumbail-area  -->
            <div class="video-text-title">
              <h2><?php echo html_escape($video_title_edit) ?></h2>
              <p class="paragraph"><?php echo html_escape($video_desc_edit)?></p>
              <div class="channel-data channel">
                <div class="image-area">
                  <img src="../uploads/images/<?php echo html_escape($userdata['user_profile'])?>">
                </div>
                <h3><?php echo html_escape($userdata['username'])?></h3>
              </div>
              <!--channel-data channel -->
              <div class="channel-data">
                <span><?php echo html_escape($results['upload_time'])?></span>
                <span><?php echo html_escape($results['views'])?> views</span>
              </div> <!-- channel-data  -->
            </div> <!-- video-text-title  -->
          </div> <!-- videos  -->
        </a> <!-- "a-link"  -->
        <?php } ?>
      </div>
      <!-- video container  -->
      <?php else : ?>
      <div class="alert-container" id="alert_container">
        <h1 class="heading-design">No result Found : <span>Upload videos ...</span>!</h1>
        <p class="paragraph-design">Feature alert: Upload videos, engage your audience...</p>
      </div>
      <?php endif; ?>

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-footer-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

    </div>
  </div>
  </div>
  <!-- footer  -->
  <?php include 'common/footerscript.php'; ?>
</body>


<script src="../assets/js/results.js"></script>
<script src="../assets/js/search-slug-file.js"></script>
<script src="../assets/js/ajax/updatanotiajax-slug-file.js"></script>
<script src="../assets/js/navbar.js"></script>

</html>