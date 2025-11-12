<?php
require_once '../includes/init.php';
checkadminSession();
checkPageParameter();
exits_user_or_block_status();
$users_data = fetchingusers();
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
    href="../uploads/images/<?php echo isset( $settingsdata['website_fav_icon'] ) ? html_escape($settingsdata['website_fav_icon']) : ""?>">
  <title><?php echo isset( $settingsdata['website_title'] ) ? html_escape($settingsdata['website_title']) : ""?> | Users Mangement.</title>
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
              <h6 class="m-0 font-weight-bold text-primary">Users</h6>
            </div>
            <div class="col mt-4">
              <span class="font-weight-bold text-md alert alert-dark" id="Form-response">Click On Button To Add A
                User!</span>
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
                              style="width: 64.797px;">ID</th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Position: activate to sort column ascending" style="width: 200.328px;">Name
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Office: activate to sort column ascending" style="width: 354.406px;">Email
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Age: activate to sort column ascending" style="width: 155.8594px;">Status</th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Start date: activate to sort column ascending" style="width: 184.547px;">
                              Registered</th>
                            <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1"
                              aria-label="Salary: activate to sort column ascending" style="width: 167.062px;">Action
                            </th>
                          </tr>
                        </thead>

                        <tbody>
                          <!-- first row  -->
                          <?php if( isset( $users_data ) && !empty($users_data)) : ?>
                          <?php foreach($users_data as $user) : ?>
                          <tr class="odd" id="userid<?php echo html_escape($user['id'])?>">
                            <td class="sorting_1"><?php echo html_escape($user['id'])?></td>
                            <td><?php echo html_escape($user['username'])?></td>
                            <td><?php echo html_escape($user['user_email'])?></td>
                            <td>
                              <?php if ( $user['Active'] ==  1) : ?>
                              <span class="btn btn-success py-0 px-1 font-weight-bold">Active</span>
                              <?php else : ?>
                              <span class="btn btn-danger py-0 px-1 font-weight-bold">Blocked</span>
                              <?php endif; ?>
                            </td>
                            <td><?php echo html_escape($user['Registerd_time'])?></td>
                            <td>
                              <div class="d-flex align-items-center">
                                <button class="btn btn-primary btn-icon-split btn-circle btn-sm align-items-center"
                                  data-toggle="modal" data-target="#Modalid<?php echo html_escape($user['id'])?>">
                                  <i class="fa-solid fa-pen-to-square"></i>
                                </button> <button
                                  class="mx-2 btn btn-danger btn-icon-split btn-circle btn-sm align-items-center"
                                  data-toggle="modal" data-target="#DeleteModalid<?php echo html_escape($user['id'])?>">
                                  <i class="fa-solid fa-trash"></i>
                                </button>
                              </div>
                            </td>
                          </tr>
                          <!-- // edit user modal -->
                          <div class="modal fade" id="Modalid<?php echo html_escape($user['id'])?>" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title font-weight-bold" id="exampleModalLongTitle">Update
                                    Users Info.</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <form action="actions/usersbackendauth.php" method="post" id="Form-update-user"
                                    data-id="<?php echo html_escape($user['id'])?>" class="ajax-user-form">
                                    <div class="mb-3 form-group">
                                      <input type="hidden" name="user_id" value="<?php echo html_escape($user['id'])?>">
                                      <label for="username" class="form-label font-weight-bold">User
                                        name</label>
                                      <input type="text" class="form-control" id="username" aria-describedby="emailHelp"
                                        value="<?php echo html_escape($user['username'])?>" name="username">
                                    </div>
                                    <div class="mb-3 form-group">
                                      <label for="Email" class="form-label font-weight-bold">Email
                                        Adress</label>
                                      <input type="email" class="form-control" id="Email"
                                        value="<?php echo html_escape($user['user_email'])?>" name="emailadress">
                                    </div>
                                    <div class="form-group mb-3">
                                      <label for="category" class="form-label font-weight-bold">User
                                        Status</label>
                                      <select class="form-control" id="category" name="activestatus">
                                        <option value="1">Active</option>
                                        <option value="0">Block</option>
                                      </select>
                                    </div>
                                    <button type="submit" class="btn btn-danger w-100 font-weight-bold">Submit</button>
                                  </form>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-dark font-weight-bold"
                                    data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- // delete modal -->
                          <div class="modal fade" id="DeleteModalid<?php echo html_escape($user['id'])?>" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title font-weight-bold" id="exampleModalLongTitle">Modal
                                    title</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <p class="font-weight-bold">Are you sure you want to delete this user ?</p>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-dark font-weight-bold"
                                    data-dismiss="modal">Cancel</button>
                                  <button type="button" class="btn btn-danger font-weight-bold" id="confirmAction"
                                    data-id="<?php echo html_escape($user['id'])?>">Confirm</button>
                                </div>
                              </div>
                            </div>
                          </div>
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
                            $paginationInfo = calculatePaginationInfo();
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