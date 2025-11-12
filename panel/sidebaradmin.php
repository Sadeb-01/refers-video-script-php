<?php
require_once '../includes/init.php';
$settingsdata = settings();
?>

<ul class="navbar-nav sidebar sidebar-dark accordion bg-black-another" id="accordionSidebar">
  <!-- //  Sidebar - Brand  -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard">
    <div class="sidebar-brand-icon">
      <i class="fa-solid fa-gear"></i>
    </div>
    <div class="sidebar-brand-text mx-3">
      <?php echo isset( $settingsdata['website_url'] ) ? $settingsdata['website_url'] : "" ; ?></div>
  </a>

  <!-- // Divider -->
  <hr class="sidebar-divider my-0">
  <!-- // Nav Item - Dashboard -->
  <li class="nav-item">
    <a class="nav-link" href="dashboard">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span></a>
  </li>
  <!-- // Nav Item - Pages Collapse Menu -->
  <li class="nav-item">
    <a class="nav-link" href="users">
      <i class="fas fa-users fa-chart-area"></i>
      <span>Users Management</span></a>
  </li>
  <!-- // Nav Item - Charts -->
  <li class="nav-item">
    <a class="nav-link" href="registeradminpage">
      <i class="fas fa-user-plus"></i>
      <span>Register New User</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="videosmanagement">
      <i class="fa-solid fa-bars-progress"></i>
      <span>Videos Management</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="embed">
      <i class="fa-solid fa-bars-progress"></i>
      <span>Embed Youtube Videos</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="videosuploadbyadmin">
      <i class="fa-solid fa-plus"></i>
      <span>Upload A video</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="categorieslisting">
      <i class="fa-solid fa-bars-progress"></i>
      <span>Categories Listing</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="categorieuploadbyadmin">
      <i class="fa-solid fa-plus"></i>
      <span>Add A Category</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="videosettings">
      <i class="fa-solid fa-gear"></i>
      <span>Manage Video settings</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="pages">
      <i class="fa-solid fa-gear"></i>
      <span>Pages Listing</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="addpages">
      <i class="fa-solid fa-gear"></i>
      <span>Add A page</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="settings">
      <i class="fa-solid fa-gear"></i>
      <span>Script Settings</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="adsmangement">
      <i class="fa-solid fa-gear"></i>
      <span>Ads</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="../">
      <i class="fa-solid fa-gear"></i>
      <span>Home page</span></a>
  </li>
  <!-- // Divider -->
  <hr class="sidebar-divider d-none d-md-block">
  <!-- // Sidebar Toggler (Sidebar) -->
</ul>