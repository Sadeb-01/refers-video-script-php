<?php
require_once 'includes/init.php';
checkProfileId();
$num_rows = FetchingUserVideos_num();
$current_user_data = profileuserdata();
$profile_videos = Fetching_videos_user_profile_page();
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
  <link rel="stylesheet" href="../assets/css/user.css">
  <link rel="stylesheet" href="../assets/css/newheader.css">
  <link rel="stylesheet" href="../assets/css/footer.css">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title>
    <?php echo isset($current_user_data['username']) ? html_escape($current_user_data['username']) : ""; ?>
    ( <?php echo isset($current_user_data['last_name']) ? html_escape($current_user_data['last_name']) : ""; ?> )
    <?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
  </title>
</head>

<body>
  <?php
  // header file included here 
  include 'common/header.php';
  ?>
  <div class="container">
    <div class="banner">
      <?php if( isset( $current_user_data ) & !empty( $current_user_data ) ) : ?>
      <h3><?php echo isset($current_user_data['username']) ? $current_user_data['username'] : ""; ?></h3>
    </div>
    <div class="parent">
      <!-- banner add goes here  -->
      <div class="banner-add-parent-mt">
        <!-- banner add  -->
        <?php include "common/banner-top-add.php"; ?>
      </div>
      <!-- banner add ended here  -->


      <form class="userinfo" action="coding/updateprofileauth.php" method="post" enctype="multipart/form-data"
        id="Form_update_profile">
        <div class="channelinfo">
          <div class="image-parent">
            <div class="imagearea">
              <img src="../uploads/images/<?php echo html_escape($current_user_data['user_profile'])?>" id="profileimage">
            </div>
            <?php if (isset($_SESSION['loggedin'])) : ?>
            <?php $uploadby = userdata(); ?>
            <?php
             if ( isset( $uploadby ) && $_SESSION['userid'] == $uploadby) {
                $userid = $_SESSION['userid'];
              ?>
            <label class="updatebtn" for="profileinput">
              <img src="../assets/img/update.png">
              <input type="file" accept="image/png, image/jpeg, image/jpg" id="profileinput" name="profile_image"
                hidden>
              <input type="hidden" value="<?php echo html_escape($userid)?>" name="userid">
            </label>
            <?php } ?>
            <?php endif; ?>
          </div>
          <div class="channeltext">
            <h2><?php echo html_escape($current_user_data['username'])?></h2>
            <p>Feature alert: Upload videos, engage your audience...</p>
            <p id="Form-response"></p>
          </div>
        </div>

        <div class="btnarea">
          <button id="update-btn" type="submit" name="updatebtn"><img src="../assets/img/subicon1.png">Update
            Profile</button>
        </div>

      </form>
      <div class="videoparent">
        <div class="videos-navbar">
          <ul class="navlist-user">
            <div class="flex-items">
              <li>Videos</li>
              <span><?php echo isset($num_rows) ? $num_rows : "" ?></span>
            </div>
          </ul>
        </div> <!-- videos-navbar/ -->
        <!-- video grid/  -->
        <?php if ( isset( $profile_videos ) && !empty($profile_videos)) : ?>
        <div class="video-grid">
          <?php foreach ($profile_videos as $video) : ?>
          <?php
              $videodata = $video['Videos_data'];
              $timeAgo = calculateTimeAgo($videodata['upload_time']);
              $video_title_edit = isset($video['video_title_edit']) ? $video['video_title_edit'] : ''; ?>
          <div class="videos" id="videoid<?php echo html_escape($videodata['video_id'])?>">
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['userid'] == userdata()) : ?>
            <div class="Delete-icon">
              <img src="../assets/img/delete.png" class="confirmAction" data-id="<?php echo html_escape($videodata['video_id'])?>">
            </div>
            <!-- Delete-icon -->
            <?php endif; ?>
            <a href="../watch/<?php echo html_escape($videodata['watch_id'])?>/<?php echo html_escape($videodata['video_url'])?>" class="a-link">
              <div class="thumbnailarea">
                <img src="../uploads/images/<?php echo html_escape($videodata['video_thumbnail'])?>">
                <span><?php echo isset( $videodata['duration'] ) && $videodata['duration'] != "00:00" ? html_escape($videodata['duration']) : "YT Live or recorded"; ?></span>
              </div> <!-- thumbnailarea -->
              <div class="videoinfo">
                <div class="text-vidoeinfo">
                  <p><?php echo html_escape($video_title_edit)?></p>
                  <div class="info-flex">
                    <span><?php echo html_escape($videodata['views'])?> views</span>
                    <span><?php echo html_escape($timeAgo)?></span>
                  </div>
                </div> <!-- .text-vidoeinfo / -->
              </div> <!-- .videoinfo / -->
            </a>
          </div>
          <!-- videos -->
          <?php endforeach; ?>
        </div>
        <div class="pagination-data">
          <div class="pagination">
            <?php
          $paginationInfo = calculatePaginationInfo_user_profile_page();
          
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
              <a href="?page=<?php echo html_escape($i); ?>"
                class="page-link border-0 <?php echo ($i == $currentPage ? "bg-transparent text-light" : "border-dark"); ?>"><?php echo html_escape($i); ?></a>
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
        </div> <!-- alert-container -->
        <?php endif; ?>
      </div>

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-footer-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

    </div>

    <!-- video parent  -->
    <div id="toast-box"></div> <!-- toast-box  -->
  </div> <!-- container  -->
  <?php endif;?>
  <!-- footer  -->
  <?php include 'common/footerscript.php'; ?>
  </script>
  <script src="../assets/js/ajax/updatanotiajax-slug-file.js"></script>
  <script src="../assets/js/search-slug-file.js"></script>
  <script src="../assets/js/profileupdate.js"></script>
  <script src="../assets/js/ajax/updateprofileajax.js"></script>
  <script src="../assets/js/ajax/deletevideoajax.js"></script>
  <script src="../assets/js/navbar.js"></script>
</body>

</html>