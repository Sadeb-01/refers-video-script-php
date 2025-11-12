<?php
require_once '../includes/init.php';
checkadminSession();
checkingpagearg();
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
  <title><?php echo isset( $settingsdata['website_title'] ) ? html_escape($settingsdata['website_title']) : "" ?> | Edit
    Pages.</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? $settingsdata['website_fav_icon'] : ""?>">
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
          <?php
          if (isset($_GET['page_id'])) {
           $page_id = $_GET['page_id'];
          }
          $connction = connect();
          $selecting_data_sql = "SELECT * FROM `admin_pages` WHERE `page_id` = '$page_i'";
          $selecting_data_sql_result = mysqli_query($connction, $selecting_data_sql);

          if (mysqli_num_rows($selecting_data_sql_result) > 0) {
          $page_data          = mysqli_fetch_assoc($selecting_data_sql_result);
          $page_name          = $page_data['page_name'];
          $page_mini_heading  = $page_data['page_mini_heading'];
          $page_heading_desc  = $page_data['page_heading_desc'];
          $page_main_text     = $page_data['page_main_text'];
          $page_id            = $page_data['page_id'];
          $page_img           = $page_data['page_img'];
          $page_url           = $page_data['page_url'];
          }

          ?>
          <!-- Content Row -->
          <div class="card shadow mb-4 w-75 pb-4 card-100-md">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Update Page : <?php echo html_escape($page_name)?></h6>
            </div>
            <form class="w-100" action="requests/pagesauth.php" method="post" id="Form-pages">
              <div class="col d-flex my-4">
                <div class="inputfields w-50">
                  <label for="inputPassword5" class="form-label font-weight-bold">Main Heading<sup
                      class="text-lg text-danger sup-custom">*</sup></label>
                  <input type="text" id="main_heading" class="form-control" name="page_name"
                    value="<?php echo html_escape($page_name)?>">
                </div>
                <div class="inputfields w-50 mx-2">
                  <label for="inputPassword5" class="form-label font-weight-bold">Mini Heading<sup
                      class="text-lg text-danger sup-custom">*</sup></label>
                  <input type="text" id="mini_heading" class="form-control" name="mini_heading"
                    value="<?php echo html_escape($page_mini_heading)?>">
                </div>
              </div>
              <div class="col d-flex my-4">
                <div class="inputfields w-50">
                  <label for="inputPassword5" class="form-label font-weight-bold">Page Url ( dont use special chars
                    )<sup class="text-lg text-danger sup-custom">*</sup></label>
                  <input type="text" id="main_heading" class="form-control" placeholder="Page Url ..." name="page_url"
                    value="<?php echo html_escape($page_url)?>">
                </div>
                <div class="w-50">
                  <label for="formFile" class="form-label font-weight-bold">Default file input example</label>
                  <input class="form-control border-0" type="file" accept="image/png, image/jpeg, image/jpg"
                    id="formFile" name="page_icon" placeholder="Page mini icon ...">
                </div>
              </div>
              <div class="col form-group my-4">
                <label for="category" class="form-label font-weight-bold">Page Status</label>
                <select class="form-control" id="category" name="page_status">
                  <option value="1">Active</option>
                  <option value="0">Block</option>
                </select>
              </div>
              <div class="col inputfields my-4">
                <label for="Description" class="form-label font-weight-bold">Heading Descirption<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <textarea id="heading_desc" class="form-control" name="heading_desc"
                  rows="4"><?php echo html_escape($page_heading_desc)?></textarea>
              </div>
              <div class="col inputfields my-4">
                <input type="hidden" name="page_id" value="<?php echo html_escape($page_id)?>">
                <input type="hidden" name="page_previous_image" value="<?php echo html_escape($page_img)?>">
                <label for="Description" class="form-label font-weight-bold">Main Text<sup
                    class="text-lg text-danger sup-custom">*</sup></label>
                <textarea id="main_text" class="form-control" name="main_text"
                  rows="8"><?php echo html_escape($page_main_text)?></textarea>
              </div>
              <div class="col justify-content-end d-flex">
                <button type="submit" class="btn btn-danger w-100 py-2 font-weight-bold">Update</button>
              </div>
              <div class="col mt-4">
                <span class="font-weight-bold text-md alert alert-dark" id="Form-response">Manage And Update The
                  Records!</span>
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
  <script src="../assets/js/ajax/updatepageajax.js"></script>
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