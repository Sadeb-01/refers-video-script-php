<?php
require_once 'includes/init.php';
// Define constant for the domain name
// List of file names
$files = array(
  'categories.php',
  'changepassword.php',
  'codeverifcation.php',
  'facebook.php',
  'forgot-password.php',
  'google.php',
  'index.php',
  'login.php',
  'logout.php',
  'newpassword.php',
  'pages.php',
  'post.php',
  'register.php',
  'results.php',
  'user.php',
  'watch.php',
  'panel/addpages.php',
  'panel/adsmangement.php',
  'panel/categorieslisting.php',
  'panel/categorieuploadbyadmin.php',
  'panel/dashboard.php',
  'panel/editpages.php',
  'panel/embed.php',
  'panel/footer.php',
  'panel/logout.php',
  'panel/navbaradmin.php',
  'panel/pages.php',
  'panel/registeradminpage.php',
  'panel/settings.php',
  'panel/sidebaradmin.php',
  'panel/users.php',
  'panel/videosettings.php',
  'panel/videosmanagement.php',
  'panel/videosuploadbyadmin.php',
  // Add more file names here
);

// Set the content type as XML
header('Content-Type: text/xml');
// Output XML declaration
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <?php foreach ($files as $file) : ?>
    <url>
      <loc><?php echo DOMAIN_NAME . "/" . htmlspecialchars($file); ?></loc>
      <lastmod><?php echo date("Y-m-d", filemtime($file)); ?></lastmod>
      <changefreq>weekly</changefreq>
      <priority>0.8</priority>
    </url>
  <?php endforeach; ?>
</urlset>