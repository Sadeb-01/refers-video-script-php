<?php
require_once 'includes/init.php';
$settingsdata = settings();
?>
<div class="footer">
  <div class="footer-data">
    <p class="footer-p mr-2">Copyright © <?php echo date("Y"); ?>
      <?php echo isset($settingsdata['website_title']) ? $settingsdata['website_title'] : ""; ?> All rights reserved .
    </p>


    <!-- for single slug file  -->
    <?php if( isset( $_GET['search'] ) || isset( $_GET['category'] ) || isset( $_GET['profile_id'] ) || isset( $_GET['page_url'] ) ) : ?>
    <a href="../pages/privacy-policy" class="mr-2">Privacy Policy</a>
    <a href="../pages/term-and-services" class="mr-2">Terms And Services</a>
    <a href="../pages/contact-us">Contact us</a>
    <!-- for double slug file  -->
    <?php elseif( isset( $_GET['v'] ) ) : ?>
    <a href="../../pages/privacy-policy" class="mr-2">Privacy Policy</a>
    <a href="../../pages/term-and-services" class="mr-2">Terms And Services</a>
    <a href="../../pages/contact-us">Contact us</a>

    <!-- for no slug file  -->
    <?php else : ?>
    <a href="pages/privacy-policy" class="mr-2">Privacy Policy</a>
    <a href="pages/term-and-services" class="mr-2">Terms And Services</a>
    <a href="pages/contact-us">Contact us</a>
    <?php endif; ?>
  </div>
</div>