<?php
require_once 'includes/init.php';
$options = fetchingoptions();
// site data 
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
  <link rel="stylesheet" href="assets/css/post.css">
  <link rel="stylesheet" href="assets/css/newheader.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Upload Your Videos Now !"); ?></title>
</head>

<body>
  <?php
  // including header from partials folder 
  include 'common/header.php';
  ?>
  <div class="container">

    <form class="parent" action="requests/postauth.php" method="post" enctype="multipart/form-data" id="Form-video">

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mb">
        <!-- banner add  -->
        <?php include "common/banner-top-add.php"; ?>
      </div>
      <!-- banner add ended here  -->


      <div class="div-header">
        <h2>Upload Videos</h2>
      </div>
      <div class="drag-video">
        <div class="thumbnail-parent">
          <div class="thumbnail-area" id="thumbnail-area">
            <!-- this input is for thumbnail  -->
            <label for="thumbnail-input" class="uploadingfeature" id="label">
              <input type="file" accept="image/png, image/jpeg, image/jpg" id="thumbnail-input" name="video_thumbnail"
                hidden>

              <div class="image" id="arrow-image">
                <img src="assets/img/upload-svgrepo-com.svg" alt="">
              </div>
            </label>
            <div class="text-content" id="text-content">
              <h3>Click on Arrow icon to select video thumbnail</h3>
              <p>Empower Your Content: Upload Videos Now !</p>
            </div>
          </div>
        </div>
        <div class="Selecting-btn-div">
          <span id="span-selectedfile"></span>
          <!-- and this label is for vidoe file  -->
          <label for="videofile-input" class="uploadingfeature">
            <input type="file" accept="video/*" name="uploadvideo" id="videofile-input" required hidden>
            <input type="hidden" name="duration" id="durationInput">
            <span type="button">Select Video</span>
          </label>
        </div>
      </div>
      <div class="video-description">
        <div class="div-header second-header">
          <h2>Video Title</h2>
        </div>
        <div class="text-area-post">
          <textarea rows="3" placeholder="Enter Title Here ..." name="video_title" id="title" onkeyup="validatetitle()"
            required></textarea>
        </div> <!-- text-area-post-->
        <div class="div-header second-header">
          <h2>Video Description</h2>
        </div> <!-- div-header -->
        <div class="text-area-post">
          <textarea rows="3" placeholder="Enter Description Here ..." name="video_description" id="Description"
            onkeyup="validatedescription()" required></textarea>
        </div> <!-- text-area-post -->
        <div class="div-header second-header">
          <h2>Select a categorie .</h2>
        </div> <!-- "div-header -->
        <div class="data">
          <select name="category_id" id="category" required>
            <?php if ( isset( $options ) && !empty($options) ) : ?>
            <?php foreach ($options as $option) : ?>
            <option value="<?php echo html_escape($option['cat_id'])?>">
              <?php echo html_escape($option['categorie_name'])?></option>
            <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div> <!-- data -->
        <div class="uploadbtn-div">
          <p id="Form-response">Click upload button to upload video</p>
          <p id="progress-status">0%</p>
          <button class="uploadbtn" onclick="return formvalidation()">Upload Video</button>
        </div>
      </div> <!-- uploadbtn-div -->
      <!-- video-description -->

      <!-- banner add goes here  -->
      <div class="banner-add-parent-mt">
        <!-- banner add  -->
        <?php include "common/banner-footer-add.php"; ?>
      </div>
      <!-- banner add ended here  -->

    </form> <!-- parent -->


  </div> <!-- container -->
  <!-- footer  -->
  <?php include 'common/footerscript.php'; ?>


  <script src="assets/js/post.js"></script>
  <script src="assets/js/ajax/notificationajax.js"></script>
  <script src="assets/js/search-normal-file.js"></script>
  <script src="assets/js/u-v-c-validation.js"></script>
  <script src="assets/js/ajax/postajax.js"></script>
  <script src="assets/js/postpage.js"></script>
  <script src="assets/js/navbar.js"></script>
</body>

</html>