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
  <link rel="stylesheet" href="assets/css/codeverification.css">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : ""?>">
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Enter Verification Code !"); ?></title>
</head>

<body>
  <div class="container">
    <div class="hero">
      <h1>GET YOUR CODE</h1>
      <p>We send you a verification code!<span></p>
      <form class="form-control" method="post" id="Form-code-verify">
        <div class="input-fields">
          <input type="text" placeholder="Enter 6 digits of code ..." id="codeinput" onkeyup="codeverificaion()"
            name="verification_code">
          <span class="error" id="codeerror"></span>
        </div>
        <button onclick="return formvalidation()" name="verify_code" id="submitbtn">VERIFY AND PROCESSED</button>
        <div class="errorparent">
          <div class="loader" id="loader"></div>
          <span class="error" id="Form-response"></span>
        </div>
      </form>
      <p>Login To Your Acconut ? <a href="logout" id="link">login</a></p>
    </div>
  </div>

  <script src="assets/js/codeverification.js"></script>
  <script src="assets/js/ajax/verifycodeajax.js"></script>
</body>

</html>