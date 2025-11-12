<?php
require_once '../includes/init.php';
checkadminSession();
exits_user_or_block_status();
$options = fetchingoptions();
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
  <link rel="stylesheet" href="../assets/css/another.css">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset($settingsdata['website_fav_icon']) ? html_escape($settingsdata['website_fav_icon']) : "" ?>">
  <title><?php echo isset( $settingsdata['website_title'] ) ? html_escape($settingsdata['website_title']) : ""?> |
    Videos Upload By Admin.</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Custom fonts for this template-->
  <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link
    href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">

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
          <div class="row w-100 justify-content-center d-flex">
            <div class="card shadow mb-4 w-100">
              <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Videos Management</h6>
              </div>
              <div class="card-body">
                <div class="table-responsive overflow-hidden">
                  <div id="dataTable_wrapper" class="dataTables_wrapper dt-bootstrap4">
                    <form action="requests/videosuploadbyadminauth.php" method="post" enctype="multipart/form-data"
                      id="Form-video-admin">
                      <div
                        class="col videosection d-flex align-items-center justify-content-center flex-column justify-self-center"
                        id="thumbnail-area">
                        <label for="thumbnail-input" id="label"
                          class="rounded-circle mb-4 bg-dark align-items-center justify-content-center d-flex overflow-hidden"
                          id="label">
                          <input type="file" accept="image/png, image/jpeg, image/jpg" id="thumbnail-input"
                            name="video_thumbnail" hidden>
                          <div class="image" id="arrow-image">
                            <img src="../assets/img/up-arrow (2).png" class="w-100 h-100">
                          </div>
                        </label>
                        <div class="text-content" id="text-content">
                          <h3 class="font-weight-bold text-xl text-center">Click on Arrow Icon to Select Video
                            Thumbnail</h3>
                          <p class="text-sm font-weight-bold text-center">Your Video Will Be Private Untill You
                            Publish Them</p>
                        </div>

                      </div>
                      <div class="col p-4 border mb-4 d-flex justify-content-center align-items-center inputfields">
                        <span class="font-weight-bold text-sm" id="span-selectedfile"></span>
                        <label for="videofile-input" class="ml-4 row">
                          <input type="file" accept="video/*" name="uploadvideo" id="videofile-input" hidden>
                          <span class="btn btn-dark rounded-pill px-4 py-3 text-sm font-weight-bold">Select Video</span>
                        </label>
                      </div>
                      <!-- thumnailarea end  -->
                      <div class="d-flex align-items-center justify-content-center">
                        <div class="card shadow mb-4 pb-4 w-100">
                          <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Video Description</h6>
                          </div>
                          <div class="w-100">
                            <div class="col d-flex my-4">
                              <div class="inputfields w-100">
                                <input type="hidden" name="duration" id="durationInput">
                                <label for="inputPassword5" class="form-label font-weight-bold">Title <sup
                                    class="text-lg text-danger sup-custom">*</sup></label>
                                <input type="text" id="title" class="form-control" name="video_title"
                                  onkeyup="validatetitle()">
                              </div>
                            </div>
                            <div class="col inputfields my-4">
                              <label for="Description" class="form-label font-weight-bold">Description<sup
                                  class="text-lg text-danger sup-custom">*</sup></label>
                              <textarea id="Description" class="form-control" name="video_description"
                                onkeyup="validatedescription()" rows="4"></textarea>
                            </div>
                            <div class="col mb-4">
                              <div class="inputfields w-50">
                                <label for="inputPassword5" class="form-label font-weight-bold">Select video
                                  category<sup class="text-lg text-danger sup-custom">*</sup></label>
                                <select class="form-select form-control d-block w-100"
                                  aria-label="Default select example" id="size-type" name="category">
                                  <?php if(!empty($options)) :?>
                                  <?php foreach($options as $option) :?>
                                  <option value="<?php echo html_escape($option['cat_id'])?>"><?php echo html_escape($option['categorie_name'])?>
                                  </option>
                                  <?php endforeach;?>
                                  <?php endif;?>
                                </select>
                              </div>
                            </div>
                            <div class="inputfields col">
                              <label class="form-label font-weight-bold">Select Video Type :</label>
                              <input type="radio" name="active_status_video" value="1" id="userRadio" checked> Public
                              <input type="radio" name="active_status_video" value="0" id="adminRadio"> Private
                            </div>
                            <div class="col justify-content-end d-flex">
                              <button type="submit" class="btn btn-dark w-100 py-2 font-weight-bold"
                                onclick="return formvalidation()">Add
                                Video</button>
                            </div>
                            <div class="col mt-4 none" id="progress_bar_parent">
                              <div class="d-flex align-items-center alert alert-success">
                                <p id="progress-status">0%</p>
                              </div>
                            </div>
                            <div class="inputfields col mt-4">
                              <p class="col-12 alert alert-danger" id="Form-response">Click Button To Upload The Video!
                              </p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                    <!-- thumnailarea -->
                  </div>
                </div>
              </div>
            </div>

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
  <script src="../assets/js/u-v-c-validation.js"></script>
  <script src="../assets/js/videosuploadbyadmin.js"></script>
  <script src="../assets/js/ajax/videospostadminajax.js"></script>
  <!-- Bootstrap core JavaScript-->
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