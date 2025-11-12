<?php
require_once '../includes/init.php';
$settingsdata = settings();
?>
<footer class="sticky-footer bg-white">
  <div class="container my-auto">
    <div class="copyright text-center my-auto">
      <span>Copyright &copy;
        <?php echo isset($settingsdata['website_title']) ? html_escape($settingsdata['website_title']) : ""; ?>
        <?php echo date("Y"); ?></span>
    </div>
  </div>';
</footer>