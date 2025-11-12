<?php
require_once '../includes/init.php';
checkadminSession();
exits_user_or_block_status();
$status_data = btndata();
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

  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title><?php echo isset( $settingsdata['website_title'] ) ? html_escape($settingsdata['website_title']) : "" ?> |
    Video Settings.</title>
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
  <link href="../assets/css/another.css" rel="stylesheet">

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
              <h6 class="m-0 font-weight-bold text-primary">Video Settings</h6>
            </div>
            <form class="w-100" action="requests/videosettingauth.php" method="post" id="Settings_form">
              <div class="col d-flex my-4">
                <div class="inputfields w-50">
                  <label for="inputPassword5" class="form-label font-weight-bold">Video File Size
                    Limit Type <sup class="text-lg text-danger sup-custom">*</sup></label>
                  <select class="form-select form-control d-block w-100" aria-label="Default select example"
                    id="size-type" name="size_type">
                    <option value="megabyte" selected>MegaByte</option>
                  </select>
                </div>
                <div class="inputfields w-50 mx-2">
                  <label for="video-size" class="form-label font-weight-bold">Video File Size
                    Limit<sup class="text-lg text-danger sup-custom">*</sup></label>
                  <?php
                                    ?>
                  <input type="text" class="form-control" id="video-size-input" value="<?php echo fetchingseize(); ?>"
                    name="videosize" onkeyup="validateInput()">
                </div>
              </div>
              <div class="col justify-content-end d-flex">
                <button type="submit" class="btn btn-dark w-100 py-2 font-weight-bold"
                  onclick="return formvalidation()">Submit</button>
              </div>
              <div class="col mt-4">
                <span class="font-weight-bold text-md alert alert-dark" id="submiterror">Manage And Update The
                  Records</span>
              </div>
            </form>
          </div>
          <!-- second card  -->
          <div class="card shadow mb-4 w-75 pb-4 card-100-md">
            <form class="w-100" action="requests/disablefeatureauth.php" method="post" id="disable_enable_feature_form">
              <div class="col d-flex my-4">
                <div class="inputfields w-100">
                  <label for="inputPassword5" class="form-label font-weight-bold">User Can Post Video Feature ? <sup
                      class="text-lg text-danger sup-custom">*</sup></label>
                </div>
              </div>
              <?php if ($status_data['disable_enable_status'] == 0) : ?>
              <div class="col justify-content-end d-flex" id="btnstatus">
                <button type="submit" id="btnstatus" class="btn btn-danger w-100 py-2 font-weight-bold"
                  name="enable_disable_btn" value="1">
                  <i class="fa fa-gear"></i> Enable</button>
              </div>
              <?php elseif ($status_data['disable_enable_status'] == 1) : ?>
              <div class="col justify-content-end d-flex" id="btnstatus">
                <button type="submit" class="btn btn-danger w-100 py-2 font-weight-bold" name="enable_disable_btn"
                  value="0">
                  <i class="fa fa-gear"></i> Disable</button>
              </div>
              <?php endif; ?>
              <div class="col mt-4">
                <span class="font-weight-bold text-md alert alert-dark" id="response">Manage And Update The
                  Records</span>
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

  <script src="../assets/js/ajax/disable_enable_featureajax.js"></script>
  <script src="../assets/js/ajax/videosizeajax.js"></script>
  <!-- Bootstrap core JavaScript-->
  <script src="../assets/vendor/jquery/jquery.min.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../assets/js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="../assets/vendor/chart.js/Chart.min.js"></script>

  <script src="../assets/js/videosettings.js"></script>

</body>

</html>