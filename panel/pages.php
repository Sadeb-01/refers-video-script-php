<?php
require_once '../includes/init.php';
checkadminSession();
checkPageParameter();
exits_user_or_block_status();
$pages_data = Fetchingpages();
$settingsdata = settings();
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description"
    content="<?php echo isset($settingsdata['site_desc']) ? html_escape($settingsdata['site_desc']) : ""?>">>

  <link rel="stylesheet" href="../assets/css/another.css">

  <title><?php echo isset( $settingsdata['website_title'] ) ? html_escape($settingsdata['website_title']) : ""?> | Pages
    Management.</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" sizes="32x32"
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : ""?>">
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
        <?php require_once 'navbaradmin.php'; ?>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- users parent Chart -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Pages</h6>
            </div>
            <div class="col mt-4">
              <span class="font-weight-bold text-md alert alert-dark" id="Form-response">Manage And Update The
                Records!</span>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <div id="dataTable_wrapper" class="dataTables_wrapper dt-bootstrap4">
                  <div class="row">

                  </div>
                  <div class="row">
                    <div class="col-sm-12">
                      <table class="table table-bordered dataTable" id="dataTable" width="100%" cellspacing="0"
                        role="grid" aria-describedby="dataTable_info" style="width: 100%;">
                        <thead>
                          <tr role="row">
                            <th class="sorting sorting_asc" tabindex="0" aria-controls="dataTable" rowspan="1"
                              colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending"
                              style="width: 22.797px;">Page Id</th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Position: activate to sort column ascending" style="width: 50.328px;">Page
                              Name
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Office: activate to sort column ascending" style="width: 154.406px;">Page Mini
                              Heading
                            </th>

                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Start date: activate to sort column ascending" style="width: 184.547px;">
                              Page Mini Desc</th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Age: activate to sort column ascending" style="width: 75.8594px;">Page Status
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Salary: activate to sort column ascending" style="width: 57.062px;">Page
                              Actions
                            </th>
                          </tr>
                        </thead>

                        <tbody>
                          <!-- first row  -->
                          <?php if ( isset( $pages_data ) && !empty($pages_data)) : ?>
                          <?php foreach ($pages_data as $page) : ?>
                          <?php $page_desc = strlen($page['page_heading_desc']) > 50 ? substr($page['page_heading_desc'], 0, 50) . "..." : $page['page_heading_desc']; ?>
                          <tr class="odd">
                            <td class="sorting_1"><?php echo html_escape($page['page_id'])?></td>
                            <td><?php echo html_escape($page['page_name'])?></td>
                            <td><?php echo html_escape($page['page_mini_heading'])?></td>
                            <td><?php echo html_escape($page_desc)?></td>
                            <td>
                              <?php if ($page['page_status'] ==  1) : ?>
                              <span class="btn btn-success py-0 px-1 font-weight-bold">Active</span>
                              <?php else : ?>
                              <span class="btn btn-warning py-0 px-1 font-weight-bold">Disabled</span>
                              <?php endif; ?>
                            </td>
                            <td>
                              <div class="d-flex align-items-center">
                                <a class="btn btn-primary btn-icon-split btn-circle btn-sm align-items-center"
                                  href="editpages.php?page_id=<?php echo html_escape($page['page_id'])?>">
                                  <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                              </div>
                            </td>
                          </tr>
                          <?php endforeach; ?>
                          <?php endif; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="col d-flex justify-content-end">
                    <div>
                      <div class="dataTables_paginate paging_simple_numbers" id="dataTable_paginate">
                        <ul class="pagination">
                          <?php
                          $paginationInfo = calculatePaginationInfo_pages();

                          if( isset( $paginationInfo ) ){

                          $currentPage = $paginationInfo['currentPage'];
                          $totalPages = $paginationInfo['totalPages'];

                          $start = 1;
                          $end = min($totalPages, 10);

                          if ($currentPage > 10) {
                            $start = $currentPage - 4;
                            $end = min($totalPages, $currentPage + 5);
                          }
                          for ($i = $start; $i <= $end; $i++) {
                          ?>
                          <li class="page-item <?php echo ($i == $currentPage ? "bg-danger" : ""); ?>">
                            <a href="?page=<?php echo html_escape($i); ?>"
                              class="page-link border-0 <?php echo ($i == $currentPage ? "bg-transparent text-light" : "border-dark"); ?>"><?php echo html_escape($i); ?></a>
                          </li>
                          <?php }
                          if ($end < $totalPages) { ?>
                          <li class="page-item">
                            <a href="?page=<?php echo ($end + 1); ?>" class="page-link border-dark">Next</a>
                          </li>
                          <?php } ?>
                          <?php } ?>
                        </ul>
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



  <script src="../assets/js/ajax/edituserajax.js"></script>
  <script src="../assets/js/ajax/deluserajax.js"></script>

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