<?php
require_once 'includes/init.php';
// site data 
is_loggedin();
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
  <link rel="stylesheet" href="assets/css/changepassword.css">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : ""?>">
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset($settingsdata['website_fav_icon']) ? $settingsdata['website_fav_icon'] : "" ?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Change Your Password."); ?></title>
</head>

<body>
  <div class="container">
    <div class="parent">
      <div class="left-panel">
        <div class="leftpaneldata">
          <img src="assets/img/change.svg">
          <h1>CHANGE YOUR PASSWORD</h1>
          <p>Back to home page <a href="index">Home</a></p>
        </div>
      </div>
      <div class="right-panel">
        <div class="formparent">
          <h1>CHANGE PASSWORD <span>!</span></h1>
          <p>Your new password must be different from previous used password</p>
          <form class="form-control" id="Change-password-form">
            <div class="input-fields">
              <label for="">Enter Old Password</label>
              <div class="input">
                <input type="password" placeholder="Enter Old Password" name="oldpassword" id="oldpasswordinput"
                  onkeyup="oldpasswordvalidation()">
                <span class="inputerror" id="oldpasserror"></span>
              </div>
            </div>
            <div class="input-fields">
              <label for="">New Password</label>
              <div class="input">
                <input type="password" placeholder="Enter New Password" name="newpassword" id="passwordinput"
                  onkeyup="passwordvalidation()">
                <span class="inputerror" id="passworderror"></span>
              </div>
            </div>
            <span class="error">Must be at least 8 chracters</span>
            <div class="input-fields">
              <label for="">Confirm New Password</label>
              <div class="input">
                <input type="password" placeholder="Confirm New Password" name="confirmnewpass" id="confirmpassinput"
                  onkeyup="confirmpassvalidation()">
                <span class="inputerror" id="confirmpasserror"></span>
              </div>
            </div>
            <span class="error warning">password and new password both should be matched !</span>
            <button onclick="return formvalidation()" class="submitbtn" id="submitbtn">CHANGE PASSWORD</button>
            <div class="errorparent">
              <div class="loader" id="loader"></div>
              <span class="inputerror" id="Form-response"></span>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script src="assets/js/changpassword.js"></script>
  <script src="assets/js/ajax/changepassajax.js"></script>
</body>

</html>