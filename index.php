<?php
require_once 'includes/init.php';
$Simple_homepage_data = Fetching_videos_home_page();
// site data 
$settingsdata = settings();
exits_user_or_block_status();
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
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <link rel="stylesheet" href="assets/css/home.css">
  <link rel="stylesheet" href="assets/css/newheader.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?>
  </title>
</head>

<body>

  <!-- header file included  -->
  <?php
  include 'common/header.php';
  ?>
  <div class="container">
    <!-- videosparent -->
    <div class="data-parent">

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-top-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

      <?php if (isset($Simple_homepage_data) && !empty($Simple_homepage_data)) : ?>
      <div class="section">
        <?php foreach ($Simple_homepage_data as $video) : ?>
        <?php
            $videodata = $video['videodata'];
            $uploadby_user = $video['uploadby'];
            $timeAgo = $video['timeAgo'];
            $video_title_edit = isset($video['video_title_edit']) ? $video['video_title_edit'] : ''; ?>
        <a href="watch/<?php echo $videodata['watch_id'] ?>/<?php echo $videodata['video_url'] ?>" class="video-design">
          <div class="videos">
            <div class="thumbnailarea">
              <img src="uploads/images/<?php echo $videodata['video_thumbnail'] ?>">
              <span><?php echo $videodata['duration'] != "00:00" ? $videodata['duration'] : "YT Live or recorded"; ?></span>
            </div>
            <div class="videoinfo">
              <div class="uploadby">
                <img src="uploads/images/<?php echo $uploadby_user['user_profile'] ?>">
              </div> <!-- uploadby -->
              <div class="text-vidoeinfo">
                <p><?php echo $video_title_edit ?></p>
                <span><?php echo $uploadby_user['username'] ?></span>
                <div class="info-flex">
                  <span><?php echo $videodata['views'] ?> views</span>
                  <span><?php echo $timeAgo ?></span>
                </div>
              </div> <!-- text-videoinfo -->
            </div> <!-- videoinfo -->
          </div> <!-- videos -->
        </a>
        <?php endforeach; ?>
      </div> <!-- section -->
      <div class="pagination-data">
        <div class="pagination">
          <?php
          $paginationInfo = calculatePaginationInfo_videos_homepage();
          
          if( isset( $paginationInfo ) ){

          $currentPage = $paginationInfo['currentPage'];
          $totalPages = $paginationInfo['totalPages'];

          $start = 1;
          $end = min($totalPages, 10);

           if ($currentPage > 10) {
           $start = $currentPage - 4;
           $end = min($totalPages, $currentPage + 5);
           }
          for ($i = $start; $i <= $end; $i++) {
          ?>
          <div class="page-item <?php echo ($i == $currentPage ? "active-page" : ""); ?>">
            <a href="?page=<?php echo $i; ?>"
              class="page-link border-0 <?php echo ($i == $currentPage ? "bg-transparent text-light" : "border-dark"); ?>"><?php echo $i; ?></a>
          </div>
          <?php }
            if ($end < $totalPages) { ?>
          <div class="page-item">
            <a href="?page=<?php echo ($end + 1); ?>" class="page-link border-dark">Next</a>
          </div>
          <?php } ?>
          <?php } ?>
        </div>
      </div>
      <?php else : ?>
      <div class="alert-container" id="alert_container">
        <h1 class="heading-design">No videos Found : <span>Upload videos ...</span>!</h1>
        <p class="paragraph-design">Feature alert: Upload videos, engage your audience...</p>
      </div>
      <?php endif; ?>


      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-footer-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

      <!-- last-video-ended here -->
    </div> <!-- data-parent -->
  </div>
  <!-- footer  -->
  <?php
  include 'common/footerscript.php';
  ?>

  <script src="assets/js/ajax/notificationajax.js"></script>
  <script src="assets/js/navbar.js"></script>
  <script src="assets/js/search-normal-file.js"></script>
</body>

</html>