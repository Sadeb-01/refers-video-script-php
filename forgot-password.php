<?php
require_once 'includes/init.php';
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
  <link rel="stylesheet" href="assets/css/recoverpassword.css">
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Recover Your Password !"); ?></title>
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">

</head>

<body>
  <div class="container">
    <div class="hero">
      <h1>FORGET PASSWORD <span>?</span></h1>
      <p>No worries , we wil send you reset instruction.</p>
      <form class="form-control" id="Form-forget-pass" method="POST">
        <div class="input-fields">
          <input type="text" name="email" placeholder="Enter your email here ..." id="emailinput"
            onkeyup="emailvalidation()">
          <span class="error" id="emailerror"></span>
        </div>
        <button onclick="return formvalidation()" name="passowrd_reset_link" id="submitbtn" type="submit">RECOVER
          PASSWORD</button>
        <div class="errorparent">
          <div class="loader" id="loader"></div>
          <span class="error" id="Form-response"></span>
        </div>
        <a href="login">LOGIN TO YOUR ACCOUNT ?</a>
      </form>
    </div>
  </div>

  <script src="assets/js/recoverpassword.js"></script>
  <script src="assets/js/ajax/forgetpassajax.js"></script>
</body>

</html>