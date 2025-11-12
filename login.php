<?php
require_once 'includes/init.php';
checkNormalSession();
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
  <link rel="stylesheet" href="assets/css/login.css">
  <link rel="stylesheet" href="assets/css/newheader.css">
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Login to our site"); ?></title>
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
</head>

<body>
  <div class="container">
    <div class="left-panel">
      <div class="parent">
        <a href="index" class="a-link-logo"><img src="uploads/images/<?php echo html_escape($settingsdata['website_logo'])?>"
            class="logo-imagee"></a>
        <h1>Login <span>!</span></h1>
        <p>Wanna go back to home? <a href="index">Click!</a></p>
        <form class="form-control" method="post" id="Form-login">
          <div class="input-fields">
            <label for="">Email Adress</label>
            <div class="input">
              <input type="email" placeholder="Example@gmail.com" name="user_email" id="emailinput"
                onkeyup="emailvalidation()">
              <span class="error" id="emailerror"></span>
            </div>
          </div>
          <div class="input-fields">
            <div class="password-heading">
              <label for="password">Password</label>
              <a href="forgot-password" id="forgetpassowrdlink">Forget Password ?</a>
            </div>
            <div class="input">
              <input type="password" placeholder="Enter 6 chracters or more" name="password" id="passwordinput"
                onkeyup="passwordvalidation()">
              <span class="error" id="passworderror"></span>
            </div>

          </div>
          <button onclick="return formvalidation()" class="submitbtn" id="submitbtn">LOGIN</button>
        </form>
        <hr>
        <span id="morelinks">Or login with</span>
        <div class="anotherlinks">
          <a href="google?login=truedata"><button id="continuewithgoogle"><img src="assets/img/google.png">SIGN
              IN WITH GOOGLE</button></a>
          <a href="facebook?login=truedata"><button id="continuewithfacebook"><img src="assets/img/facebook.png">SIGN IN
              WITH FACEBOOK</button></a>
        </div>
        <div class="errorparent">
          <div class="loader" id="loader"></div>
          <span class="error" id="Form-response">
            <?php // Check if the session variable is set
            if (isset($_SESSION['logout_message'])) {
              echo html_escape($_SESSION['logout_message']);
              // Clear the session variable to show the message only once
              unset($_SESSION['logout_message']);
            } ?>
          </span>
        </div>
      </div>
    </div>
    <?php
    ?>
    <div class="right-panel">
      <div class="rightpaneldata">
        <img src="assets/img/login.svg">
        <h1>LOGIN TO YOUR ACCOUNT</h1>
        <p>Does'nt have an account yet ? <a href="register">Sign up</a></p>
      </div>
    </div>
  </div>
  <script src="assets/js/login.js"></script>
  <!-- <script src="assets/jquery/login.js"></script> -->
  <script src="assets/js/ajax/loginajax.js"></script>
</body>

</html>