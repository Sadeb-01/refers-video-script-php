<?php
require_once '../includes/init.php';
checkadminSession();
exits_user_or_block_status();
$adds = fetching_adds_data_admin();
$settingsdata = settings();
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : ""?>">
  <title><?php echo isset( $settingsdata['website_title'] ) ? html_escape($settingsdata['website_title']) : ""?> | Ads</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Custom fonts for this template-->
  <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="../assets/css/another.css">
  <link
    href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/another.css">
</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <?php
    require_once 'sidebaradmin.php';
    ?>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <?php
        require_once 'navbaradmin.php';
        ?>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">
          <!-- Content Row -->
          <div class="card shadow mb-4 w-75 pb-4 card-100-md">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Ads Integration</h6>
            </div>
            <form class="w-100" method="post" id="adsmanemnentform" enctype="multipart/form-data">
              <div class="col inputfields my-4">
                <label for="top_banner_ad" class="form-label font-weight-bold">Top Banner Ad<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <textarea id="top_banner_ad" class="form-control" name="top_banner_ad" rows="4"
                  placeholder="Top Banner Ad ..."><?php echo (!empty($adds) && isset($adds['top_add'])) ? $adds['top_add'] : ''; ?></textarea>
                <input type="hidden" name="col_id"
                  value="<?php echo (!empty($adds) && isset($adds['add_id'])) ? $adds['add_id'] : ''; ?>">
              </div>
              <div class="col inputfields my-4">
                <label for="bottom_banner_ads" class="form-label font-weight-bold">Footer Banner Ad<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <textarea id="bottom_banner_add" class="form-control" name="bottom_banner_add" rows="4"
                  placeholder="Bottom Banner Ad ..."><?php echo (!empty($adds) && isset($adds['bottom_add'])) ? $adds['bottom_add'] : ''; ?>
                </textarea>
              </div>
              <div class="col inputfields my-4">
                <label for="sidebar_add" class="form-label font-weight-bold">Sidebar Ad<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <textarea id="sidebar_add" class="form-control" name="sidebar_ad" rows="8"
                  placeholder="Sidebar Ad ..."><?php echo (!empty($adds) && isset($adds['sidebar_add'])) ? $adds['sidebar_add'] : ''; ?></textarea>
              </div>
              <div class="col justify-content-end d-flex">
                <button type="submit" class="btn btn-danger w-100 py-2 font-weight-bold">Update</button>
              </div>
              <div class="col mt-4">
                <span class="font-weight-bold text-md alert alert-dark" id="Form-response">Click On Button To Update The
                  Record!</span>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!-- /.container-fluid -->
  </div>
  <!-- End of Main Content -->
  <!-- Footer -->
  <?php
  require_once 'footer.php';

  ?>
  <!-- End of Footer -->

  </div>
  <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Bootstrap core JavaScript-->
  <script src="../assets/vendor/jquery/jquery.min.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/ajax/addajax.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../assets/js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="../assets/vendor/chart.js/Chart.min.js"></script>

</body>

</html>