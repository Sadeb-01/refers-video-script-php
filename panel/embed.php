<?php
require_once '../includes/init.php';
checkadminSession();
exits_user_or_block_status();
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
  <title><?php echo isset( $settingsdata['website_title'] ) ?  html_escape($settingsdata['website_title']) : "" ?> | Add
    Pages</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ?  html_escape($settingsdata['website_fav_icon']) : "" ?>">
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
              <h6 class="m-0 font-weight-bold text-primary">Import Video</h6>
            </div>
            <div class="response-data" id="response_data">
              <div class="thumbnail-image-area">
                <img src="../assets/img/preview_banner_ic.png" id="preview_thumbnail" class="thumbnail-image-embed">
              </div>
              <div class="video-info px-2 mt-4">
                <label for="Description" class="form-label font-weight-bold text-danger">Video Title<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <span class="font-weight-bold text-dark d-block" id="video_title">DIY Home Decor: Creative Ideas for
                  Stylish Living Space</span>
                <label for="Description" class="form-label font-weight-bold mt-2 text-danger">Video Description<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <span class="font-weight-bold text-dark d-block" id="video_description">What is the description of
                  Nature? Nature is all the animals, plants, and other things in the world that are not made by people,
                </span>
              </div>
            </div>
            <form class="w-100" action="../actions/addpagesauth.php" method="post" id="embedform"
              enctype="multipart/form-data">
              <div class="col inputfields my-4">
                <label for="Description" class="form-label font-weight-bold">Paste Your Youtube Link Here!<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <input id="heading_desc" class="form-control" name="embedlink"
                  placeholder="Paste Your Youtube Link Here!">
              </div>
              <div class="col justify-content-end d-flex">
                <button type="submit" class="btn btn-dark w-100 py-2 font-weight-bold">Import Video</button>
              </div>
              <div class="col mt-4">
                <p class="alert alert-success font-weight-bold" id="form-response">Click On Import To Import The Video!
                </p>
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
  <script src="../assets/js/ajax/embedajax.js"></script>
  <script src="../assets/js/pages_forms_validations.js"></script>
  <script src="../assets/vendor/jquery/jquery.min.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../assets/js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="../assets/vendor/chart.js/Chart.min.js"></script>

</body>

</html>