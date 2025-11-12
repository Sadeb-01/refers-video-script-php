<?php
require_once 'includes/init.php';
checkSessionHashC();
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
  <link rel="stylesheet" href="assets/css/newpassword.css">
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Create New Password"); ?></title>
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
</head>

<body>
  <div class="container">
    <div class="hero">
      <h1>SET NEW PASSWORD</h1>
      <p>Must be at least 8 chracters.</p>
      <form class="form-control" method="post" id="Form-new-password">
        <input type="hidden" name="verify_token"
          value="<?php if (isset($_GET['token'])) { echo html_escape($_GET['token']); } ?>">
        <div class="input-fields">
          <label for="">New password</label>
          <div class="input">
            <input type="password" placeholder="Choose a password" name="new_password" id="passwordinput"
              onkeyup="passwordvalidation()">
            <span class="inputerror" id="passworderror"></span>
          </div>
        </div>
        <span class="error">Must be at least 8 chracters</span>
        <div class="input-fields">
          <label for="">Confirm new password</label>
          <div class="input">
            <input type="password" placeholder="Confirm new password" name="confirm_new_passsword" id="confirmpassinput"
              onkeyup="confirmpassvalidation()">
            <span class="inputerror" id="confirmpasserror"></span>
          </div>
        </div>
        <span class="error">New password and new confirm password both should be matched !</span>
        <button onclick="return formvalidation()" name="update_password" id="submitbtn" type="submit">RESET
          PASSWORD</button>
        <div class="errorparent">
          <div class="loader" id="loader"></div>
          <span class="inputerror" id="Form-response"></span>
        </div>
        <p>Back to login page <a href="logout">login</a></p>
      </form>
    </div>
  </div>
  <script src="assets/js/newpassword.js"></script>
  <script src="assets/js/ajax/newpassajax.js"></script>
</body>

</html>