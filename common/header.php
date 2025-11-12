<?php
include_once __DIR__ . '/../includes/init.php';
$connection = connect();
$notidata = notifications();
$num_rows_active_notifications = num_rows_active_notifications();
if (isset($_SESSION['loggedin'])) {
  $user_all_data = getUserData($connection);
  $useremail_edit = $user_all_data['useremail_edit'];
  $userdata = $user_all_data['userdata'];
}
$settingsdata = settings();
?>
<header class="header">
  <div class="header-data">
    <div class="logo">
      <!-- for single slug file  -->
      <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
      <img src="../assets/img/menu.png" class="menuicon" id="menuicon">
      <a href="../index" class="a-link-logo"><img src="../uploads/images/<?php echo html_escape($settingsdata['website_logo'])?>"
          class="logo-imagee"></a>
      <!-- for double slug file  -->
      <?php elseif( isset( $_GET['v'] ) ) : ?>
      <img src="../../assets/img/menu.png" class="menuicon" id="menuicon">
      <a href="../../index" class="a-link-logo"><img
          src="../../uploads/images/<?php echo html_escape($settingsdata['website_logo'])?>" class="logo-imagee"></a>
      <!-- if the files does not required slug  -->
      <?php else : ?>
      <img src="assets/img/menu.png" class="menuicon" id="menuicon">
      <a href="index" class="a-link-logo"><img src="uploads/images/<?php echo html_escape($settingsdata['website_logo'])?>"
          class="logo-imagee"></a>
      <?php endif; ?>
    </div>
    <div class="navbar">
      <form class="search-form" id="search-form-mobile" method="get">
        <!-- for single slug file  -->
        <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
        <button type="submit"><img src="../assets/img/s-icon.png"></button>
        <input type="search" placeholder="Search by Title , Description" name="search"
          value="<?php Showingresultsfor() ?>" id="searchInput" required>
        <button type="button" id="closebtn"><img src="../assets/img/close.png"></button>
        <!-- for double slug file  -->
        <?php elseif( isset( $_GET['v'] ) ) : ?>
        <button type="submit"><img src="../../assets/img/s-icon.png"></button>
        <input type="search" placeholder="Search by Title , Description" name="search"
          value="<?php Showingresultsfor() ?>" id="searchInput" required>
        <button type="button" id="closebtn"><img src="../../assets/img/close.png"></button>
        <!-- if slug not exists  -->
        <?php else : ?>
        <button type="submit"><img src="assets/img/s-icon.png"></button>
        <input type="search" placeholder="Search by Title , Description" name="search"
          value="<?php Showingresultsfor() ?>" id="searchInput" required>
        <button type="button" id="closebtn"><img src="assets/img/close.png"></button>
        <?php endif; ?>
      </form>
      <ul class="navlist navlist-small" id="navlist">
        <!-- for single slug file  -->
        <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
        <li><a href="../index">Home</a></li>
        <li><a href="../categories">Categories</a></li>
        <?php if (isset($_SESSION['loggedin'])) : ?>
        <li><a href="../post">Upload</a></li>
        <li><a href="../user/<?php echo html_escape($userdata['id'])?>">Profile</a></li>
        <li class="p-r">
          <span class="notification_btn">
            <img src="../assets/img/notification.svg" id="notification_btn" data-id="<?php echo html_escape($userdata['id'])?>">
          </span>
          <?php if ($num_rows_active_notifications !== 0) : ?>
          <span id="num_rows"><?php echo html_escape($num_rows_active_notifications)?></span>
          <?php endif ?>
        </li>
        <?php endif; ?>
        <!-- for double slug file  -->
        <?php elseif( isset( $_GET['v'] ) ) : ?>
        <li><a href="../../index">Home</a></li>
        <li><a href="../../categories">Categories</a></li>
        <?php if (isset($_SESSION['loggedin'])) : ?>
        <li><a href="../../post">Upload</a></li>
        <li><a href="../../user/<?php echo html_escape($userdata['id'])?>">Profile</a></li>
        <li class="p-r">
          <span class="notification_btn">
            <img src="../../assets/img/notification.svg" id="notification_btn" data-id="<?php echo html_escape($userdata['id'])?>">
          </span>
          <?php if ($num_rows_active_notifications !== 0) : ?>
          <span id="num_rows"><?php echo html_escape($num_rows_active_notifications)?></span>
          <?php endif ?>
        </li>
        <?php endif; ?>
        <!-- for no slug file  -->
        <?php else : ?>
        <li><a href="index">Home</a></li>
        <li><a href="categories">Categories</a></li>
        <?php if (isset($_SESSION['loggedin'])) : ?>
        <li><a href="post">Upload</a></li>
        <li><a href="user/<?php echo html_escape($userdata['id'])?>">Profile</a></li>
        <li class="p-r">
          <span class="notification_btn">
            <img src="assets/img/notification.svg" id="notification_btn" data-id="<?php echo html_escape($userdata['id'])?>">
          </span>
          <?php if ($num_rows_active_notifications !== 0) : ?>
          <span id="num_rows"><?php echo html_escape($num_rows_active_notifications)?></span>
          <?php endif ?>
        </li>
        <?php endif; ?>
        <?php endif;?>
      </ul>
      <ul class="navlist" id="btnnavlist">
        <!-- for single slug file  -->
        <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
        <li id="searchicon"><img src="../assets/img/search.png"></li>
        <!-- for double slug file  -->
        <?php elseif( isset( $_GET['v'] ) ) : ?>
        <li id="searchicon"><img src="../../assets/img/search.png"></li>
        <!-- for no slug file  -->
        <?php else : ?>
        <li id="searchicon"><img src="assets/img/search.png"></li>
        <?php endif;?>

        <?php if (!isset($_SESSION['loggedin'])) : ?>
        <!-- for single slug file  -->
        <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
        <li><a href="../login">Sign in</a></li>
        <li id="joinbtn"><a href="../register">Register</a></li>
        <!-- for double slug file  -->
        <?php elseif( isset( $_GET['v'] ) ) : ?>
        <li><a href="../../login">Sign in</a></li>
        <li id="joinbtn"><a href="../../register">Register</a></li>
        <!-- if slug not exists  -->
        <?php else : ?>
        <li><a href="login">Sign in</a></li>
        <li id="joinbtn"><a href="register">Register</a></li>
        <?php endif;?>
        <?php else : ?>
        <div class="user-profile" id="profileimgae">
          <!-- for single slug file  -->
          <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
          <div class="uploadby-profile"><img src="../uploads/images/<?php echo html_escape($userdata['user_profile']); ?>"></div>
          <!-- for double slug file  -->
          <?php elseif( isset( $_GET['v'] ) ) : ?>
          <div class="uploadby-profile"><img src="../../uploads/images/<?php echo html_escape($userdata['user_profile']); ?>"></div>
          <!-- for no slug file  -->
          <?php else : ?>
          <div class="uploadby-profile"><img src="uploads/images/<?php echo html_escape($userdata['user_profile']);?>"></div>
          <?php endif; ?>
          <div class="t-parent">
            <span><?php echo html_escape($userdata['username']); ?></span>
            <span><?php echo html_escape($useremail_edit);?></span>
          </div>
        </div>
        <?php endif; ?>
    </div>
  </div>
  <?php if (isset($_SESSION['loggedin'])) : ?>

  <div class="modal-header" id="modalheader">
    <div class="profilearea-modal">
      <div class="image-header-profile">
        <!-- for single slug file  -->
        <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
        <img src="../uploads/images/<?php echo html_escape($userdata['user_profile']) ?>" alt="">
        <!-- for double slug file  -->
        <?php elseif( isset( $_GET['v'] ) ) : ?>
        <img src="../../uploads/images/<?php echo html_escape($userdata['user_profile']) ?>" alt="">
        <!-- for no slug file  -->
        <?php else : ?>
        <img src="uploads/images/<?php echo html_escape($userdata['user_profile'])?>" alt="">
        <?php endif; ?>
      </div>
      <div class="text">
        <h3><?php echo html_escape($userdata['username'])?></h3>
        <p><?php echo html_escape($useremail_edit)?></p>
      </div>
    </div>

    <!-- for single slug file code  -->
    <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
    <div class="Modal-btns">
      <a href="../user/<?php echo html_escape($userdata['id'])?>">
        <img src="../assets/img/profile.png" alt="">
        Profile
      </a>
      <?php if (isset($_SESSION['admin_access'])) : ?>
      <a href="../panel/dashboard">
        <img src="../assets/img/adminpanel.png" alt="">
        Admin Panel
      </a>
      <?php endif; ?>
      <a href="../changepassword">
        <img src="../assets/img/change.png" alt="">
        Change Password
      </a>
      <a href="../logout" class="lastbtn">
        <img src="../assets/img/logout.png" alt="">
        Logout
      </a>
    </div>
    <!-- for double slug file  -->
    <?php elseif( isset( $_GET['v'] ) ) : ?>
    <div class="Modal-btns">
      <a href="../../user/<?php echo html_escape($userdata['id'])?>">
        <img src="../../assets/img/profile.png" alt="">
        Profile
      </a>
      <?php if (isset($_SESSION['admin_access'])) : ?>
      <a href="../../panel/dashboard">
        <img src="../../assets/img/adminpanel.png" alt="">
        Admin Panel
      </a>
      <?php endif; ?>
      <a href="../../changepassword">
        <img src="../../assets/img/change.png" alt="">
        Change Password
      </a>
      <a href="../../logout" class="lastbtn">
        <img src="../../assets/img/logout.png" alt="">
        Logout
      </a>
    </div>
    <!-- if the slug does not exists  -->
    <?php else : ?>
    <div class="Modal-btns">
      <a href="user/<?php echo html_escape($userdata['id'])?>">
        <img src="assets/img/profile.png" alt="">
        Profile
      </a>
      <?php if (isset($_SESSION['admin_access'])) : ?>
      <a href="panel/dashboard">
        <img src="assets/img/adminpanel.png" alt="">
        Admin Panel
      </a>
      <?php endif; ?>
      <a href="changepassword">
        <img src="assets/img/change.png" alt="">
        Change Password
      </a>
      <a href="logout" class="lastbtn">
        <img src="assets/img/logout.png" alt="">
        Logout
      </a>
    </div>
    <?php endif; ?>
  </div>

  <div class="modal-header noti-modal" id="noti_modal">
    <div class="notifcation-heading">
      <h3>Notifications : <?php echo html_escape($userdata['username'])?></h3>
    </div>
    <?php if (!empty($notidata)) : ?>
    <?php foreach ($notidata as $notifications) : ?>
    <?php $noti_subject = $notifications['notification_data'];
          $noti_user_data = $notifications['user_data'];
          $video_id = $notifications['video_id'];
          $video_url = $notifications['video_url'];
          ?>
    <div class="notification margin-bottom-2">
      <!-- for single slug file  -->
      <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
      <a class="profilearea-modal" href="../watch/<?php echo html_escape($video_id)?>/<?php echo html_escape($video_url)?>">
        <div class="image-header-profile mini-image">
          <img src="../uploads/images/<?php echo html_escape($noti_user_data['user_profile'])?>" alt="">
        </div>
        <div class="text">
          <h3><?php echo html_escape($noti_user_data['username'])?></h3>
          <p><?php echo html_escape($noti_subject['noti_subject'])?></p>
        </div>
      </a>
      <!-- for double slug file  -->
      <?php elseif( isset( $_GET['v'] ) ) : ?>
      <a class="profilearea-modal" href="../../watch/<?php echo html_escape($video_id)?>/<?php echo html_escape($video_url)?>">
        <div class="image-header-profile mini-image">
          <img src="../../uploads/images/<?php echo html_escape($noti_user_data['user_profile'])?>" alt="">
        </div>
        <div class="text">
          <h3><?php echo html_escape($noti_user_data['username']) ?></h3>
          <p><?php echo html_escape($noti_subject['noti_subject']) ?></p>
        </div>
      </a>
      <!-- for no slug file  -->
      <?php else : ?>
      <a class="profilearea-modal" href="watch/<?php echo html_escape($video_id)?>/<?php echo html_escape($video_url)?>">
        <div class="image-header-profile mini-image">
          <img src="uploads/images/<?php echo html_escape($noti_user_data['user_profile'])?>" alt="">
        </div>
        <div class="text">
          <h3><?php echo html_escape($noti_user_data['username'])?></h3>
          <p><?php echo html_escape($noti_subject['noti_subject'])?></p>
        </div>
      </a>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php else : ?>
    <h4 class="hdesign">No Notifications Found ...</h4>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</header>