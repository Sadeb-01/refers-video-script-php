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
  <link rel="stylesheet" href="assets/css/signup.css">
  <link rel="stylesheet" href="assets/css/newheader.css">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : "" ?>">
  <link rel="icon" type="image/png" sizes="32x32"
    href="uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : ""?>">
  <title><?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?> |
    <?php echo html_escape("Register User"); ?></title>
</head>

<body>
  <div class="container">
    <div class="left-panel">
      <div class="leftpaneldata">
        <img src="assets/img/signup.svg">
        <h1>CREATE A NEW ACCOUNT</h1>
        <p>Already have an account <a href="login">login !</a></p>
      </div>
    </div>
    <div class="right-panel">
      <div class="formparent">
        <a href="index" class="a-link-logo"><img src="uploads/images/<?php echo html_escape($settingsdata['website_logo'])?>"
            class="logo-imagee"></a>
        <h1>Sign up <span>!</span></h1>
        <p>Already have an account <a href="login">login !</a></p>
        <form class="form-control" id="Form-signup" method="post">
          <div class="formheader">
            <div class="input-fields">
              <label for="">Name</label>
              <div class="input">
                <input type="text" placeholder="Your name" id="nameinput" name="name" onkeyup="namevalidation()">
                <span class="error" id="nameerror"></span>
              </div>
            </div>
            <div class="input-fields">
              <label for="">Last name</label>
              <div class="input">
                <input type="text" placeholder="Your last name" name="lastname" id="lastnameinput"
                  onkeyup="lastnamevalidation()">
                <span class="error" id="lastnameerror"></span>
              </div>
            </div>
          </div>
          <div class="input-fields">
            <label for="">Email</label>
            <div class="input">
              <input type="email" placeholder="Example@gmail.com" name="email" id="emailinput"
                onkeyup="emailvalidation()">
              <span class="error" id="emailerror"></span>
            </div>
          </div>
          <div class="input-fields">
            <label for="">Password</label>
            <div class="input">
              <input type="password" placeholder="Choose a password" name="password" id="passwordinput"
                onkeyup="passwordvalidation()">
              <span class="error" id="passworderror"></span>
            </div>
          </div>
          <div class="input-fields">
            <label for="">Retype your Password</label>
            <div class="input">
              <input type="password" placeholder="Retype Password" name="confirmpassword" id="confirmpassinput"
                onkeyup="confirmpassvalidation()">
              <span class="error" id="confirmpasserror"></span>
            </div>
          </div>
          <div class="acceptcheckbox">
            <input type="checkbox" id="checkbox" name="accepted">
            <p>I accepted all <a href="pages?page_url=termscondtions">terms & conditions</a>.</p>
          </div>
          <button class="nothing" onclick="return formvalidation()" id="submitbtn">LOGIN</button>
        </form>
        <hr>
        <span id="morelinks">Or login with</span>
        <div class="anotherlinks">
          <a href="google?signup=truedata"><button id="continuewithgoogle"><img
                src="assets/img/google.png">GOOGLE</button></a>
          <a href="facebook?signup=truedata"><button id="continuewithfacebook"><img
                src="assets/img/facebook.png">FACEBOOK</button></a>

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
  </div>
  <script src="assets/js/signup.js"></script>
  <script src="assets/js/ajax/signupajax.js"></script>
</body>

</html>