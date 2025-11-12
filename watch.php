<?php
require_once 'includes/init.php';
// watch id 
Get_watch_id();
// watch id returned in watchid()
watchid();
exits_user_or_block_status_slug_2();
// videos comments 
$current_video_comments = FetchingVidoesComment();
// upload by user data 
$uploadby_user = FechingVideodbdata();
// current video data 
$current_video_data = SelectingVideoFDB();
// upload time
$uplaodtime = $current_video_data['upload_time'];
// calculating time  
$timeago = calculateTimeAgo($uplaodtime);
// sujjection videos data 
$sujjection_videos = FetchingRelatedvideosSujjections();
// site data 
$settingsdata = settings();

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.plyr.io/3.6.2/plyr.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : ""?>">
  <link rel="stylesheet" href="../../assets/css/video.css">
  <link rel="stylesheet" href="../../assets/css/newheader.css">
  <link rel="stylesheet" href="../../assets/css/footer.css">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <title>
    <?php echo isset($current_video_data['video_title']) ? html_escape($current_video_data['video_title']) : ""; ?>
    <?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
  </title>
  <style>
  .active {
    background-color: #000 !important;
    color: #fff !important;
  }
  </style>
</head>

<body>
  <!-- header start form here -->
  <?php
  // header file included here 
  include 'common/header.php';
  ?>

  <!-- header ender here -->
  <div class="container">

    <div class="left-panel">
      <!-- video section  -->
      <?php if (isset( $current_video_data ) && $current_video_data['video_source'] == 0 ) : ?>
      <div class="video-section">
        <video id="player" controls>
          <source src="../../uploads/videos/<?php echo html_escape($current_video_data['video_name']) ?>"
            type="video/mp4" />
        </video>
        <span id="videoid" data_id="<?php echo html_escape($current_video_data['video_id'])?>"></span>
      </div>
      <?php elseif (isset( $current_video_data ) && $current_video_data['video_source']  == 1 ) : ?>
      <span id="videoid" data_id="<?php echo html_escape($current_video_data['video_id'])?>"></span>
      <iframe class="video-section"
        src='https://www.youtube.com/embed/<?php echo html_escape($current_video_data['video_name'])?>' frameborder='0'
        allowfullscreen></iframe>
      <?php endif; ?>
      <?php
      // video view count 
      include 'includes/helpers/manageviews.php';
      VideosViewsCount();
      ?>
      <!-- banner add goes here  -->
      <div class="banner-add-parent-mt">
        <!-- banner add  -->
        <?php include "common/banner-top-add.php"; ?>
      </div>
      <!-- banner add ended here  -->
      <div class="video_data_parent">
        <div class="video-title">
          <p><?php echo html_escape($current_video_data['video_title'])?></p>
        </div>
        <!-- video data like desc or information -->
        <div class="videobackend_data">
          <div class="videodata">
            <!-- channel info  -->
            <div class="channelinfo">
              <div class="channel-name">
                <div class="channel-image">
                  <img src="../../uploads/images/<?php echo html_escape($uploadby_user['user_profile'])?>">
                </div>
                <div class="channel-text">
                  <h3><?php echo html_escape($uploadby_user['username'])?></h3>
                </div>
              </div>
              <div class="sub-btn">
                <a href="../../user/<?php echo html_escape($uploadby_user['id'])?>"><button type="button">Visit
                    Profile</button></a>
              </div>
            </div>
            <?php if (isset($_SESSION['loggedin'])) : ?>
            <?php echo Fetchinglikes(); ?>
            <?php else : ?>
            <?php echo Fetchinglikes_for_no_logedin_in() ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <!-- video title -->

      <!-- thread desc -->
      <div class="video_desctiption_parnt">
        <div class="video-description" id="videodescription">
          <?php if ( isset( $current_video_data ) ) : ?>
          <div class="desc-flexing">
            <div class="desc-header">
              <span><?php echo html_escape($current_video_data['views'])?> Views</span>
              <span><?php echo html_escape($timeago)?></span>
            </div>
            <!-- desc-header -->
            <div class="hidebtn">
            </div>
          </div>
          <!-- desc-flexing -->
          <div class="para-desc">
            <p><?php echo html_escape($current_video_data['video_desc'])?></p>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <!-- video_desctiption_parnt -->
      <!-- comments container -->
      <div class="comments-container">
        <h4 class="comment-heading">Comments</h4>
        <div class="form-container-comment">
          <form action="requests/commentauth.php" method="post" id="comment_form">
            <div class="input-field">
              <input type="hidden" name="videoid" value="<?php echo html_escape($current_video_data['video_id'])?>">
              <input type="hidden" name="uploadby" value="<?php echo html_escape($current_video_data['uploadby'])?>">
              <textarea name="comment_content" rows="4" placeholder="Comment ...." required></textarea>
            </div>
            <div class="data-end">
              <p id="Comment_form_response"></p>
              <button class="form-button" id="comment-form-button">
                Add Comment
              </button>
            </div>
          </form>
        </div>


        <!-- banner add goes here  -->
        <div class="banner-add-parent-mb">
          <!-- banner add  -->
          <?php include "common/banner-footer-add.php"; ?>
        </div>
        <!-- banner add ended here  -->

        <!-- form-container-comment -->
        <div class="first_comment" id="first_comment">
        </div>
        <?php 
          if( isset( $current_video_comments ) ) {
          if (!empty($current_video_comments)) {
          $comments = $current_video_comments;
          foreach ($comments as $comment) {
            $commentdata = $comment['comments_data'];
            $uploadby_user = $comment['uploadby'];
            $submittime = $commentdata['comment_time'];
            $t_ago = calculateTimeAgo($submittime); ?>
        <div class="comments" id="commentid<?php echo html_escape($commentdata['comment_id'])?>">
          <div class="profile-data">
            <div class="comments-image">
              <img src="../../uploads/images/<?php echo html_escape($uploadby_user['user_profile']); ?>">
            </div>
            <div class="comments-text">
              <div class="comment-text-header">
                <h3><?php echo html_escape($uploadby_user['username']); ?></h3>
                <span><?php echo html_escape($t_ago); ?></span>
              </div>
              <p><?php echo html_escape($commentdata['comment_data']); ?></p>
            </div>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['userid'] == $commentdata['comment_by']) : ?>
            <div class="comment-footer">
              <img src="../../assets/img/trash-bin.png" class="little-image confirmAction"
                data-id="<?php echo html_escape($commentdata['comment_id']); ?>">
            </div>
            <?php endif; ?>
          </div>
        </div>
        <?php }
        }}else { ?>
        <div class="alert-container" id="alert_container">
          <img src="../../assets/svg-icons/n-one.svg" alt="">
          <h1 class="heading-design">No Comments Found : <span>Be the first person</span>!</h1>
          <p class="paragraph-design">feature alert: Upload videos, engage your audience...</p>
        </div>
        <?php } ?>
      </div>
      <!-- comments container -->
    </div>
    <div class="right-panel">
      <!-- side bar goes here  -->
      <div class="sidebar-ad-parent">
        <!-- add  -->
        <?php include "common/sidebaradd.php"; ?>

        <!-- side bar add ende here  -->
      </div>
      <!-- sidebar add  -->
      <!-- sujjestion video container -->
      <div class="videos-container">
        <!-- first sujjestion video -->
        <?php
        if ( isset( $sujjection_videos ) && !empty($sujjection_videos)) {
          foreach ($sujjection_videos as $sujj_video) {
            $videodata = $sujj_video['videosdata'];
            $user_data = $sujj_video['user_data'];
            $video_title_edit = $sujj_video['video_title_edit'];
            $videodesc_edit = $sujj_video['videodesc_edit'];
            $u_c_time = calculateTimeAgo($videodata['upload_time']);
        ?>
        <a href="../../watch/<?php echo html_escape($videodata['watch_id'])?>/<?php echo html_escape($videodata['video_url'])?>"
          class="a-link">
          <div class="suggestion-video">
            <div class="thumbnailarea">
              <img src="../../uploads/images/<?php echo html_escape($videodata['video_thumbnail']); ?>">
              <p class="video-duration-tagg">
                <?php echo isset( $videodata['duration'] ) && $videodata['duration'] != "00:00" ? html_escape($videodata['duration']) : "YT Live or recorded"; ?>
              </p>
            </div>
            <div class="video-data">
              <h3 class="title"><?php echo html_escape($video_title_edit); ?></h3>
              <p> C - N : <?php echo html_escape($user_data['username']); ?></p>
              <p class="secondone paragraph"><?php echo html_escape($videodesc_edit); ?></p>
              <div class="information-flex">
                <p><?php echo html_escape($videodata['views']); ?> views.</p>
                <p><?php echo html_escape($u_c_time); ?></p>
              </div>
              <!-- video data  -->
            </div>
          </div>
          <!-- sujjection videos  -->
        </a>
        <!-- links  -->
        <?php }
        } ?>
        <!-- last sujjestion video -->
        <div class="showmoresujjestionsbtn">
          <span>End the era of subjugation videos.</span>
        </div>
        <!-- showmoreresults btn -->
      </div>
    </div>
    <!-- right panel -->
    <div id="toast-box"></div> <!--  toast-box -->
  </div>
  <!-- container  -->
  <!-- footer  -->
  <?php include 'common/footerscript.php'; ?>


  <script src="https://cdn.plyr.io/3.6.2/plyr.js"></script>
  <script src="../../assets/js/search_slug_2_file.js"></script>
  <script src="../../assets/js/ajax/update_noti_status_slug_2_file_ajax.js"></script>
  <script src="../../assets/js/ajax/likedislikeajax.js"></script>
  <script src="../../assets/js/ajax/commentajax.js"></script>
  <script src="../../assets/js/watchpage.js"></script>
  <script src="../../assets/js/video.js"></script>
  <script src="../../assets/js/ajax/commentdeleteajax.js"></script>

  <script>
  const player = new Plyr('#player');
  </script>
  <script src="../../assets/js/navbar.js"></script>

</body>

</html>