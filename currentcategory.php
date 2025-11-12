<?php
require_once 'includes/init.php';
$Categorie_page_data = fetching_videos_current_category_page();
$categofy_info = fetching_categofy_info();
exits_user_or_block_status_slug_1();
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
    href="../uploads/images/<?php echo html_escape($settingsdata['website_fav_icon'])?>">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <link rel="stylesheet" href="../assets/css/categories.css">
  <link rel="stylesheet" href="../assets/css/newheader.css">
  <link rel="stylesheet" href="../assets/css/footer.css">
  <link rel="stylesheet" href="../assets/css/home.css">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    Showing Resutls <?php echo isset( $_GET['category'] ) ? html_escape($_GET['category']) : ""; ?></title>
</head>

<body>

  <?php
  // header file included here 
  include 'common/header.php';
  ?>
  <!-- header ended here  -->
  <!-- container -->
  <div class="container_categories edit_container">
    <!-- videosparent -->
    <div class="data-parent">

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-top-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

      <div class="category_heading">
        <?php if (isset($categofy_info) && !empty( $categofy_info )) : ?>
        <h1 class='heading_category'>Showing Result For
          <b><?php echo html_escape($categofy_info['categorie_name']);?> </b> Category
        </h1>
        <?php endif; ?>
      </div>
      <?php if (isset( $Categorie_page_data ) && !empty($Categorie_page_data) ) : ?>
      <div class="section">
        <?php foreach ($Categorie_page_data as $video) : ?>
        <?php
        $videodata = $video['videodata'];
        $uploadby_user = $video['uploadby'];
        $timeAgo = $video['timeAgo'];
        $video_title_edit = isset($video['video_title_edit']) ? $video['video_title_edit'] : ''; ?>
        <a href="../watch/<?php echo html_escape($videodata['watch_id'])?>/<?php echo html_escape($videodata['video_url'])?>"
          class="video-design">
          <div class="videos">
            <div class="thumbnailarea">
              <img src="../uploads/images/<?php echo html_escape($videodata['video_thumbnail'])?>">
              <span><?php echo isset($videodata['duration']) && $videodata['duration'] != "00:00" ? html_escape($videodata['duration']) : "Live Video"; ?></span>
            </div>
            <div class="videoinfo">
              <div class="uploadby">
                <img src="../uploads/images/<?php echo html_escape($uploadby_user['user_profile'])?>">
              </div> <!-- uploadby -->
              <div class="text-vidoeinfo">
                <p><?php echo html_escape($video_title_edit)?></p>
                <span><?php echo html_escape($uploadby_user['username'])?></span>
                <div class="info-flex">
                  <span><?php echo html_escape($videodata['views'])?> views</span>
                  <span><?php echo html_escape($timeAgo)?></span>
                </div> <!-- info-flex -->
              </div> <!-- text-videoinfo -->
            </div> <!-- videoinfo -->
          </div> <!-- videos -->
        </a>
        <?php endforeach; ?>
      </div>
      <div class="pagination-data">
        <div class="pagination">
          <?php
          $paginationInfo = calculatePaginationInfo_categories_page();


          if( isset( $paginationInfo ) ) {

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
            <a href="?page=<?php echo html_escape($i); ?>"
              class="page-link border-0 <?php echo ($i == $currentPage ? "bg-transparent text-light" : "border-dark"); ?>"><?php echo html_escape($i); ?></a>
          </div>
          <?php }
            if ($end < $totalPages) { ?>
          <div class="page-item">
            <a href="?page=<?php echo ($end + 1); ?>" class="page-link border-dark">Next</a>
          </div>
          <?php } ?>
          <?php  }?>
        </div>
      </div>
      <?php else : ?>
      <div class="alert-container" id="alert_container">
        <h1 class="heading-design">No Videos Found : <span>Upload videos ...</span>!</h1>
        <p class="paragraph-design">Feature alert: Upload videos, engage your audience...</p>
      </div> <!-- alert-container -->
      <?php endif; ?>

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-footer-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

    </div>
  </div> <!-- container -->
  <!-- footer  -->
  <?php include 'common/footerscript.php'; ?>
  <script src="../assets/js/ajax/updatanotiajax-slug-file.js"></script>
  <script src="../assets/js/search-slug-file.js"></script>
  <script src="../assets/js/ajax/notificationajax.js"></script>
  <script src="../assets/js/navbar.js"></script>
</body>

</html>