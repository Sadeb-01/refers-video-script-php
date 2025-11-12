<?php
require_once(__DIR__ . '/../init.php');

function checkadminSession()
{
  // Check if 'loggedin' and 'admin_access' session variables are not set
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    // Redirect the user to index.php
    header("location: ../index");
    exit(); // Ensure that no further code is executed after the redirect
  }
}
function getUserData($connection)
{
  if (isset($_SESSION['loggedin'])) {
    $id = $_SESSION['userid'];
    $user_sql = "SELECT * FROM `users` WHERE `id` = $id";
    $user_sql_result = mysqli_query($connection, $user_sql);
    $userdata = mysqli_fetch_assoc($user_sql_result);

    if ($userdata) {
      $useremail = $userdata['user_email'];
      $useremail_edit = strlen($useremail) > 15 ? substr($useremail, 0, 10) . "..." : $useremail;

      return [
        'userdata' => $userdata,
        'useremail_edit' => $useremail_edit,
        // Add more fields as needed
      ];
    }
  }

  // Return a default value or handle the case where the user is not logged in
  return null;
}

function checkPageParameter()
{
  // Check if the 'page' parameter is set in the URL
  if (isset($_GET['page'])) {
    // Check if the 'page' parameter is empty
    if (empty($_GET['page'])) {
      // Redirect to categorieslisting.php if 'page' is empty
      header("location: dashboard");
      exit(); // Ensure script stops executing after the redirection
    }
  }
}

function checkingemail($args)
{
  $connection = connect();
  $email = $args;

  if (empty(SMTPHOST) || empty(SMTP_USERNAME) || empty(SMTP_PASSWORD) || empty(SMTP_SENDER_EMAIL_ADDRESS) || empty(SMTP_ENCRYPTION) || empty(SMTP_PORT)) {
    return "Sorry, This Action Is Disabled.";
  }


  if (empty($email)) {
    return 'missing fields';
  }
  $token = md5(rand());
  $verificaitoncode = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
  $verificaitoncode_hash = password_hash($verificaitoncode, PASSWORD_DEFAULT);
  $email = senitizingdata($email);

  $email = mysqli_real_escape_string($connection, $email);

  $Registeration_source = 1;
  $checkemail = "SELECT * FROM users WHERE user_email = ? AND `Registeration_source`= ? limit 1";
  if ($stmt = mysqli_prepare($connection, $checkemail)) {
    mysqli_stmt_bind_param($stmt, 'si', $email, $Registeration_source);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $getname  = $row['username'];
      $getemail = $row['user_email'];

      $_SESSION['useremail'] = $getemail;


      $updatetoken = "UPDATE `users` SET `verify_token`= ? WHERE `user_email`= ? AND `Registeration_source` = ?";
      if ($updatestmt = mysqli_prepare($connection, $updatetoken)) {
        mysqli_stmt_bind_param($updatestmt, 'ssi', $token, $getemail, $Registeration_source);
        if (mysqli_stmt_execute($updatestmt)) {
          $status = send_verification_code($getname, $getemail, $verificaitoncode);
          if ($status === true) {
            $duration = 600;
            // header("location: ../codeverificaion/index.php");
            $_SESSION['HASH-C'] = $verificaitoncode_hash;
            $_SESSION['email']  = $getemail;
            $_SESSION['verify_token']  = $token;
            $_SESSION['start']  = time();
            $_SESSION['duration'] = $duration;
            return 'done';
          } else if ($status === false) {
            return 'something went wrong please try later';
          }
        } else {
          return 'something went wrong !';
        }
      } else {
        return 'update token query does not prepared';
      }
    } else {
      return 'email does not exist in the database';
    }
  } else {
    return 'check query does not prepared';
  }
}


function checkSessionHashC()
{
  // Check if the 'HASH-C' session variable is not set
  if (!isset($_SESSION['HASH-C'])) {
    // Redirect to login.php with an error message
    header("location: login");
    exit(); // Ensure script stops executing after the redirection
  }
  $duration = $_SESSION['duration'];
  $start = $_SESSION['start'];
  if (time() - $start > $duration) {
    header("location: logout");
  }
}


/**
 * Sanitizes input data to enhance security and prevent common vulnerabilities.
 *
 * @param string $data The input data to be sanitized.
 * @return string The sanitized data.
 */
function senitizingdata($data)
{
  // Remove backslashes from the input data to prevent SQL injection and other security issues.
  $data = stripslashes($data);

  // Convert special characters to HTML entities to prevent XSS attacks and maintain data integrity.
  // ENT_QUOTES: Convert both single and double quotes to HTML entities.
  // 'UTF-8': Specify the character encoding.
  $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

  // Replace newline characters with spaces to ensure consistent formatting.
  $data = str_replace(array("\r\n", "\n", "\r"), ' ', $data);

  // Trim leading and trailing whitespace to improve data consistency.
  $data = trim($data);

  // Return the sanitized data.
  return $data;
}

function checkNormalSession()
{
  // Check if the 'loggedin' session variable is set
  if (isset($_SESSION['loggedin'])) {
    // Redirect to index.php
    header("location: index");
    exit(); // Ensure script stops executing after the redirection
  }
}

function is_loggedin()
{
  // Check if the 'loggedin' session variable is set
  if (!isset($_SESSION['loggedin'])) {
    // Redirect to index.php
    header("location: login");
    exit(); // Ensure script stops executing after the redirection
  }
}


/**
 * Fetches categories from the database.
 *
 * @return array An array of categories with truncated descriptions for display.
 */
function FetchingCategories()
{
  // Establish a database connection.
  $connection = connect();

  // Define pagination parameters.
  $itemsPerPage = 10;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Validate the current page value.
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page).
    $currentPage = 1;
  }

  // Calculate the offset for the SQL query based on pagination.
  $offset = ($currentPage - 1) * $itemsPerPage;

  // SQL query to fetch categories with pagination.
  $All_categories_sql = "SELECT * FROM categories ORDER BY `timestamp` DESC LIMIT $offset, $itemsPerPage";
  $All_categories_sql_result = $connection->query($All_categories_sql);

  // Check if there are categories in the result.
  if (mysqli_num_rows($All_categories_sql_result) > 0) {
    // Initialize an array to store categories.
    $categories = [];

    // Loop through the result set and format data.
    while ($Categories_data = mysqli_fetch_assoc($All_categories_sql_result)) {
      // Truncate category description for display.
      $categorie_desc = $Categories_data['categorie_desc'];
      $categorie_desc_edit = strlen($categorie_desc) > 40 ? substr($categorie_desc, 0, 40) . "..." : $categorie_desc;

      // Add formatted category data to the array.
      $categories[] = [
        'categories_desc_edit' => $categorie_desc_edit,
        'categories_data' => $Categories_data,
      ];
    }

    // Return the array of categories.
    return $categories;
  }
}
/**
 * Updates category data in the database.
 *
 * @param array $POST_REQUEST The POST request data containing category information.
 * @return string A message indicating the result of the update operation.
 */

function updatingcategoriessdata($POST_REQUEST)
{
  $connection   = connect();
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "please login first";
  }

  $catid     = $POST_REQUEST['cat_id'];
  $categorie_name  = $POST_REQUEST['categorie_name'];
  $categorie_desc = $POST_REQUEST['categorie_desc'];
  $cat_image_admin = $POST_REQUEST['cat_image_admin'];
  $cate_image = $POST_REQUEST['cate_image'];

  $selecting_sql = "SELECT * FROM `categories` WHERE `categorie_name` = '$categorie_name' AND `cat_id` <> '$catid'";
  $selecing_sql_result = mysqli_query($connection, $selecting_sql);
  if (mysqli_num_rows($selecing_sql_result) > 0) {
    return "Categorie Already Exists";
  }

  $catid           = mysqli_real_escape_string($connection, $catid);
  $categorie_name  = mysqli_real_escape_string($connection, $categorie_name);
  $categorie_desc  = mysqli_real_escape_string($connection, $categorie_desc);
  $cat_image_admin = mysqli_real_escape_string($connection, $cat_image_admin);
  $cate_image      = mysqli_real_escape_string($connection, $cate_image);



  if (empty($catid) || empty($categorie_name) || empty($categorie_desc) || empty($cat_image_admin) || empty($cate_image)) {
    return "missing fields";
  }

  $selecting_categorie_sql = "SELECT * FROM `categories` WHERE `cat_id` = $catid LIMIT 1";
  $selecting_categorie_sql_result = mysqli_query($connection, $selecting_categorie_sql);

  if (mysqli_num_rows($selecting_categorie_sql_result) > 0) {

    $updaing_data_sql = "UPDATE `categories` SET  `cate_image` = '$cate_image', `cat_image_admin` = '$cat_image_admin', 
    `categorie_name` = '$categorie_name', `categorie_desc` = '$categorie_desc' WHERE `categories`.`cat_id` = $catid";
    if (mysqli_query($connection, $updaing_data_sql)) {
      return 'data inserted succesfully';
    } else {
      return 'an error occured';
    }
  } else {
    return 'no user found in the database';
  }
}

function Deleting_categories_function($catid)
{
  $connection = connect();
  $catid = $catid;
  $catid = senitizingdata($catid);

  if (empty($catid)) {
    return 'missing fields';
  }
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "please login first";
  }
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  // Define the directory for uploading images.
  $img_dir = '../uploads/images/';
  // Check if the directory is writable.
  $write_able_status_img_dir = isDirectoryWritable_cat($img_dir);
  if ($write_able_status_img_dir) {
    return "The directory is not writable or does not exist.";
  }

  $selecting_categorie_sql = "SELECT * FROM `categories` WHERE `cat_id` = $catid LIMIT 1";
  $selecting_categorie_sql_result = mysqli_query($connection, $selecting_categorie_sql);
  $categoriedata = mysqli_fetch_assoc($selecting_categorie_sql_result);

  $category = $categoriedata['cat_id'];
  $selecting_video_sql = "SELECT * FROM `videos` WHERE `category` = '$category'";
  $selecting_video_sql_result = mysqli_query($connection, $selecting_video_sql);
  if (mysqli_num_rows($selecting_video_sql_result) > 0) {
    return "Please Delete Child Videos First !";
  } else {
    if (mysqli_num_rows($selecting_categorie_sql_result) > 0) {
      $delete_categorie_sql = "DELETE FROM `categories` WHERE `categories`.`cat_id` = $catid";
      if (mysqli_query($connection, $delete_categorie_sql)) {
        $categoreminiimageFilePath = '../uploads/images/' . $categoriedata['cate_image'] . '';
        $categoreimageFilePath = '../uploads/images/' . $categoriedata['cat_image_admin'] . '';
        if (file_exists("$categoreimageFilePath") || file_exists("$categoreminiimageFilePath")) {
          // Check if the file exists before attempting to delete it
          if ($categoriedata['cate_image'] != "removed.jpg") {
            unlink("$categoreminiimageFilePath");
          }
          if ($categoriedata['cat_image_admin'] != "removed.jpg") {
            unlink("$categoreimageFilePath");
          }
        }
        // else {
        //     return "something went wrong please try later";
        // }
        return 'images deleted successfully';
      } else {
        return 'an error accured';
      }
    } else {
      return 'no record found in the database';
    }
  }
}
// exist user or validate user 
function exits_user_or_block_status()
{
  $connection = connect();
  if (isset($_SESSION['loggedin'])) {
    $userid = $_SESSION['userid'];
    $select_user_sql = "SELECT * FROM `users` WHERE `id` = '$userid' LIMIT 1";
    $select_user_sql_result = mysqli_query($connection, $select_user_sql);

    if (mysqli_num_rows($select_user_sql_result) > 0) {
      $data = mysqli_fetch_assoc($select_user_sql_result);
      if ($data['Active'] == "0") {
        header("location: logout");
      }
    } else {
      header("location: logout");
    }
  }
}
// exist user or validate user 
function exits_user_or_block_status_slug_1()
{
  $connection = connect();
  if (isset($_SESSION['loggedin'])) {
    $userid = $_SESSION['userid'];
    $select_user_sql = "SELECT * FROM `users` WHERE `id` = '$userid' LIMIT 1";
    $select_user_sql_result = mysqli_query($connection, $select_user_sql);

    if (mysqli_num_rows($select_user_sql_result) > 0) {
      $data = mysqli_fetch_assoc($select_user_sql_result);
      if ($data['Active'] == "0") {
        header("location: ../logout");
      }
    } else {
      header("location: ../logout");
    }
  }
}
// exist user or validate user 
function exits_user_or_block_status_slug_2()
{
  $connection = connect();
  if (isset($_SESSION['loggedin'])) {
    $userid = $_SESSION['userid'];
    $select_user_sql = "SELECT * FROM `users` WHERE `id` = '$userid' LIMIT 1";
    $select_user_sql_result = mysqli_query($connection, $select_user_sql);

    if (mysqli_num_rows($select_user_sql_result) > 0) {
      $data = mysqli_fetch_assoc($select_user_sql_result);
      if ($data['Active'] == "0") {
        header("location: ../../logout");
      }
    } else {
      header("location: ../../logout");
    }
  }
}


/**
 * Calculates pagination information for categories.
 *
 * @return array An array containing the current page and total pages.
 */
function calculatePaginationInfo_categories()
{
  // Establish a database connection.
  $connection = connect();

  // Define pagination parameters.
  $itemsPerPage = 10;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Validate the current page value.
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page).
    $currentPage = 1;
  }


  // Query to count the total number of categories.
  $sql = "SELECT COUNT(*) AS total FROM categories";
  $result = $connection->query($sql);

  // Fetch the total number of categories.
  $row = $result->fetch_assoc();
  $totalPages = ceil($row['total'] / $itemsPerPage);

  // Close the database connection.
  $connection->close();

  // Return an array containing pagination information.
  return [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages
  ];
}

// Function to generate HTML for a specific category ID
function generateCategoryHTML($cat_id, $connection)
{
  $html = "";

  $selecting_categorie_sql = "SELECT * FROM `categories` WHERE `cat_id` = $cat_id LIMIT 1";
  $selecting_categorie_sql_result = mysqli_query($connection, $selecting_categorie_sql);
  $Categories_data = mysqli_fetch_assoc($selecting_categorie_sql_result);

  $categorie_desc = $Categories_data['categorie_desc'];
  $categorie_desc_edit = strlen($categorie_desc) > 40 ? substr($categorie_desc, 0, 40) . "..." : $categorie_desc;

  $html .= '<tr class="odd" id="categorieid' . $Categories_data['cat_id'] . '">';
  $html .= '<td class="sorting_1">' . $Categories_data['cat_id'] . '</td>';
  $html .= '<td>';
  $html .= '<div class="col">';
  $html .= '<img src="../uploads/images/' . $Categories_data['cat_image_admin'] . '"';
  $html .= 'class="img-thumbnail custom-size d-block">';
  $html .= '</div>';
  $html .= '</td>';
  $html .= '<td class="align-middle">';
  $html .= '<p class="font-weight-bold text-s">' . $categorie_desc_edit . '</p>';
  $html .= '</td>';
  $html .= '<td class="align-middle">';
  $html .= '<button class="btn btn-dark py-0 px-1" type="button">' . $Categories_data['categorie_name'] . '</button>';
  $html .= '</td>';
  $html .= '<td class="align-middle">' . $Categories_data['timestamp'] . '</td>';
  $html .= '<td class="align-middle">';
  $html .= '<div class="d-flex align-items-center">';
  $html .= '<button class="mx-2 btn btn-primary btn-icon-split btn-circle btn-sm align-items-center" data-toggle="modal" data-target="#Modalid' . $Categories_data['cat_id'] . '">';
  $html .= '<i class="fa-solid fa-pen-to-square"></i>';
  $html .= '</button>';
  $html .= '<button class="mx-2 btn btn-danger btn-icon-split btn-circle btn-sm align-items-center"  data-toggle="modal" data-target="#DeleteModalid' . $Categories_data['cat_id'] . '">';
  $html .= '<i class="fa-solid fa-trash"></i> ';
  $html .= '</button>';
  $html .= '</div>';
  $html .= '</td>';
  $html .= '</tr>';

  return $html;
}
// categorie script page backend 
/**
 * Retrieves the total number of categories from the database.
 *
 * @return int The total number of categories.
 */
function allcategoriesnumbers()
{
  // Establish a database connection.
  $connection = connect();

  // Query to select all categories.
  $categories_num_sql = "SELECT * FROM `categories`";
  $categories_num_sql_result = mysqli_query($connection, $categories_num_sql);

  // Count the number of rows (categories) returned by the query.
  $numrows = mysqli_num_rows($categories_num_sql_result);

  // Close the database connection.
  mysqli_close($connection);

  // Return the total number of categories.
  return $numrows;
}


/**
 * Retrieves data for all categories from the database.
 *
 * @return array An array containing data for each category.
 */
function categores_data()
{
  // Establish a database connection.
  $connection = connect();

  // SQL query to select all categories ordered by timestamp in descending order.
  $categories_sql = "SELECT * FROM `categories` ORDER BY `timestamp` DESC";
  $categories_sql_result = mysqli_query($connection, $categories_sql);

  // Initialize an array to store category data.
  $categories = [];

  // Check if there are categories in the result.
  if (mysqli_num_rows($categories_sql_result) > 0) {
    // Loop through the result set and format data for each category.
    while ($categories_data = mysqli_fetch_assoc($categories_sql_result)) {
      $categories[] = [
        'categorie_name' => $categories_data['categorie_name'],
        'cate_image' => $categories_data['cate_image'],
        'categorie_desc' => $categories_data['categorie_desc'],
        'cat_timestamp' => $categories_data['timestamp'],
        'categorie_url' => $categories_data['categorie_url'],
        // Add other fields as needed
      ];
    }

    // Close the database connection.
    mysqli_close($connection);

    // Return the array containing category data.
    return $categories;
  }

  // Close the database connection.
  mysqli_close($connection);

  // Return an empty array if there are no categories.
  return [];
}

// categories upload by admin backend functions 
/**
 * Inserts category data into the database.
 *
 * @param array $categorie_mini_icon The mini icon file data.
 * @param array $categorie_thumbnail The thumbnail file data.
 * @param string $categorie_title The title of the category.
 * @param string $categorie_description The description of the category.
 * @return string A message indicating the result of the insert operation.
 */
function insert_cat_db($categorie_mini_icon, $categorie_thumbnail, $categorie_title, $categorie_description)
{
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  $connection     = connect();
  $categorie_mini_icon       = $categorie_mini_icon;
  $categorie_thumbnail       = $categorie_thumbnail;
  $categorie_title           = $categorie_title;
  $categorie_description     = $categorie_description;


  $categorie_title           = mysqli_real_escape_string($connection, $categorie_title);
  $categorie_description     = mysqli_real_escape_string($connection, $categorie_description);

  $selecing_sql = "SELECT * FROM `categories` WHERE `categorie_name` = '$categorie_title'";
  $selecing_sql_result = mysqli_query($connection, $selecing_sql);
  if (mysqli_num_rows($selecing_sql_result) > 0) {
    return "Categorie Already Exists";
  }

  if (isset($_SESSION['loggedin'])) {
    $uploadby = $_SESSION['userid'];
  } else {
    return 'please login first';
  }

  $imagesdirectry = '../uploads/images/';
  $write_able_status = isDirectoryWritable_cat($imagesdirectry);
  if ($write_able_status) {
    return "The directory is not writable or does not exist.";
  }
  if (empty($categorie_mini_icon) || empty($categorie_thumbnail) || empty($categorie_title) || empty($categorie_description)) {
    return "missing fields";
  }


  $category_title_with_hyphens = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($categorie_title));


  $category_title_with_hyphens = str_replace(['- ', ' -', '| ', ' ', ':', ',', '&#039;', '|', '?', '#', '%'], ['', '', '', '-', '', '', '', '', '', '', ''], strtolower($categorie_title));

  // escaping the string 
  $category_title_with_hyphens = mysqli_real_escape_string($connection, $category_title_with_hyphens);


  if ($categorie_mini_icon['error'] === 0 && $categorie_thumbnail['error'] === 0) {
    $categorie_mini_icons_dir = '../uploads/images/';
    // $categorie_mini_icon_name = uniqid() . '_' . $categorie_mini_icon['name'];
    $categorie_mini_icon_name = uniqid() . ".jpg";
    $categorie_mini_icons_target = $categorie_mini_icons_dir . $categorie_mini_icon_name;

    $thumbnailuploadDir = '../uploads/images/';
    // $thumbnail_name = uniqid() . '_' . $categorie_thumbnail['name'];
    $thumbnail_name = uniqid() . ".jpg";
    $thumbnailtargetfile = $thumbnailuploadDir . $thumbnail_name;

    if (move_uploaded_file($categorie_mini_icon['tmp_name'], $categorie_mini_icons_target) && move_uploaded_file($categorie_thumbnail['tmp_name'], $thumbnailtargetfile)) {
      $thumbnail_name = senitizingdata($thumbnail_name);
      $status = insert_cat_into_db($uploadby, $categorie_mini_icon_name,  $thumbnail_name, $categorie_title, $categorie_description, $category_title_with_hyphens, $connection);
      if ($status === "data inserted succesfully") {
        return "successfully inserted";
      } else if ($status === "something went wrong please try later") {
        return "something went wrong please try later";
      } else if ($status === "something went wrong please try later .") {
        return "something went wrong please try later .";
      }
    } else {
      return "Error uploading the video.";
    }
  } else {
    return "Error: Failed";
  }
}

function isDirectoryWritable_cat($directory)
{
  if (!is_dir($directory) || !is_writable($directory)) {
    return true;
  }
}

function insert_cat_into_db($uploadby, $categorie_mini_icon_name,  $thumbnail_name, $categorie_title, $categorie_description, $category_slug, $connection)
{
  $query = "INSERT INTO `categories` (`uploadby`, `cat_image_admin`, `cate_image`,  `categorie_name`, `categorie_desc`, `categorie_url`) VALUES (?,?,?,?,?,?)";
  if ($insertingstmt = mysqli_prepare($connection, $query)) {
    mysqli_stmt_bind_param($insertingstmt, 'isssss',  $uploadby, $thumbnail_name, $categorie_mini_icon_name, $categorie_title, $categorie_description, $category_slug);
    mysqli_stmt_execute($insertingstmt);

    if (mysqli_affected_rows($connection)) {
      return 'data inserted succesfully';
    } else {
      return "something went wrong please try later";
    }
  } else {
    return "something went wrong please try later .";
  }
}


// change password backend code 
/**
 * Changes the user's password.
 *
 * @param array $args An associative array containing oldpassword, newpassword, and confirmnewpass.
 * @return string A message indicating the result of the password change operation.
 */
// change password function
function changepassword($args)
{
  $connection         = connect();
  $oldpassword        =   $args['oldpassword'];
  $newpassword        =   $args['newpassword'];
  $confirmnewpass     =   $args['confirmnewpass'];



  if (empty($oldpassword) || empty($newpassword) || empty($confirmnewpass)) {
    return 'Missing fields';
  }


  $oldpassword        = mysqli_real_escape_string($connection, $oldpassword);
  $newpassword        = mysqli_real_escape_string($connection, $newpassword);
  $confirmnewpass     = mysqli_real_escape_string($connection, $confirmnewpass);


  $checkoldpass       = confirmoldpass($oldpassword);

  if ($checkoldpass == 'password matched') {
    if ($newpassword == $confirmnewpass) {
      $hash = password_hash($newpassword, PASSWORD_DEFAULT);
      $id   = $_SESSION['userid'];
      $sql  = "UPDATE `users` SET `password`= ? WHERE `id`= ?";
      if ($stmt = mysqli_prepare($connection, $sql)) {
        mysqli_stmt_bind_param($stmt, 'si', $hash, $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_affected_rows($connection)) {
          return 'password updated';
        } else {
          return 'password does not updated';
        }
      } else {
        return 'update query does not prepared';
      }
    } else {
      return 'passowrd does not match';
    }
  }
  if ($checkoldpass == 'mismatch password') {
    return "mismatch password";
  }
  if ($checkoldpass == 'no record found in the database') {
    return "no record found in the database";
  }
  if ($checkoldpass == 'query does not prepared') {
    return "query does not prepared";
  }
}



// checkin old passowrd
function confirmoldpass($oldpassword)
{
  $connection = connect();

  $query      = "SELECT * FROM `users` WHERE `id` = ?";
  if ($statment   = mysqli_prepare($connection, $query)) {
    mysqli_stmt_bind_param($statment, 'i', $_SESSION['userid']);
    mysqli_stmt_execute($statment);

    $result = mysqli_stmt_get_result($statment);

    if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);

      if (password_verify($oldpassword, $row['password'])) {
        return 'password matched';
      } else {
        return 'mismatch password';
      }
    } else {
      return 'no record found in the database';
    }
  } else {
    return 'query does not prepared';
  }
}


// code verification backend 
/**
 * Verify a code against the stored hash in the session.
 *
 * @param string $args The code to be verified.
 * @return mixed Returns true if the code is valid, otherwise returns an error message.
 */

function codeverification($args)
{
  $connection  = connect();
  $verify_code = $args;

  if (empty($verify_code)) {
    return 'missing fields';
  }
  $verify_code = senitizingdata($verify_code);
  $verify_code = mysqli_real_escape_string($connection, $verify_code);

  // hash verify
  if (isset($_SESSION['HASH-C'])) {
    if (password_verify($verify_code, $_SESSION['HASH-C'])) {
      $token = $_SESSION['verify_token'];
      return true;
    } else {
      return 'invalid code';
    }
  } else {
    return 'invalid acitivity';
  }
}



function fetching_categofy_info()
{
  // Check if the 'category' parameter is set in the URL.
  if (isset($_GET['category'])) {
    // Establish a database connection.
    $connection = connect();

    $category = $_GET['category'];

    // SQL query to select the category based on the category name.
    $cat_select_sql = "SELECT * FROM `categories` WHERE `categorie_url` = '$category' limit 1";
    $cat_select_sql_result = mysqli_query($connection, $cat_select_sql);

    // Check if the category exists.
    if (mysqli_num_rows($cat_select_sql_result) > 0) {
      $cat_data = mysqli_fetch_assoc($cat_select_sql_result);
      return $cat_data;
    }

    return null;
  }
  return null;
}


// time calculation 
/**
 * Calculate the time difference between the given timestamp and the current time in a human-readable format.
 *
 * @param string $uploadtime The timestamp to calculate the time difference from.
 * @return string Human-readable time difference.
 */
function calculateTimeAgo($uploadtime)
{
  // Create a DateTime object for the given timestamp.
  $timezone = new DateTimeZone('UTC');
  $givenDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $uploadtime, $timezone);
  $givenTimestamp = $givenDateTime->getTimestamp();

  // Get the current timestamp.
  $currentDateTime = new DateTime('now', $timezone);
  $currentTimestamp = $currentDateTime->getTimestamp();

  // Calculate the time difference in seconds.
  $timeDifference = $currentTimestamp - $givenTimestamp;

  // Initialize the timeAgo variable.
  $timeAgo = '';

  // Determine the appropriate time unit based on the time difference.
  if ($timeDifference >= 2592000) { // 30 days * 24 hours * 60 minutes * 60 seconds
    $months = floor($timeDifference / 2592000);
    $timeAgo = "$months month" . ($months > 1 ? 's' : '') . " ago";
  } elseif ($timeDifference >= 86400) {
    $days = floor($timeDifference / 86400);
    $timeAgo = "$days day" . ($days > 1 ? 's' : '') . " ago";
  } elseif ($timeDifference >= 3600) {
    $hours = floor($timeDifference / 3600);
    $timeAgo = "$hours hour" . ($hours > 1 ? 's' : '') . " ago";
  } elseif ($timeDifference >= 60) {
    $minutes = floor($timeDifference / 60);
    $timeAgo = "$minutes minute" . ($minutes > 1 ? 's' : '') . " ago";
  } else {
    $seconds = $timeDifference;
    $timeAgo = "$seconds second" . ($seconds > 1 ? 's' : '') . " ago";
  }

  // Return the human-readable time difference.
  return $timeAgo;
}


// dashboard page backend code 
/**
 * Retrieve the total number of users, videos, and categories from the database.
 *
 * @return array An associative array containing the total number of users, videos, and categories.
 */
function rows_data()
{
  // Establish a database connection.
  $connection = connect();

  // Retrieve the total number of users.
  $users_sql = "SELECT * FROM `users`";
  $user_result = mysqli_query($connection, $users_sql);
  $users_num = mysqli_num_rows($user_result);

  // Retrieve the total number of videos.
  $videos_sql = "SELECT * FROM videos";
  $videos_result = mysqli_query($connection, $videos_sql);
  $videos_num = mysqli_num_rows($videos_result);

  // Retrieve the total number of categories.
  $categories_sql = "SELECT * FROM `categories`";
  $categories_result = mysqli_query($connection, $categories_sql);
  $categories_num = mysqli_num_rows($categories_result);

  // Create an associative array containing the total number of users, videos, and categories.
  $values[] = [
    'TOTAL USERS' => $users_num,
    'TOTAL VIDEOS' => $videos_num,
    'TOTAL CATEGORIES' => $categories_num
  ];

  // Return the array containing the total numbers.
  return $values;
}

// login page backend code 
/**
 * Attempt to log in a user based on the provided email and password.
 *
 * @param array $args An associative array containing user_email and password.
 * @return string The result of the login attempt.
 */
function userlogin($args)
{
  $connection = connect();
  $email      = $args['user_email'];
  $password   = $args['password'];


  if (empty($email) || empty($password)) {
    return 'missing fields';
  }

  $email      = mysqli_real_escape_string($connection, $email);
  $password   = mysqli_real_escape_string($connection, $password);

  $registeration_source     = 1;

  $selecting_user_query      = "SELECT * FROM `users` WHERE `user_email` = ? AND `Registeration_source` = ?";

  if ($selecting_user_stmt = mysqli_prepare($connection, $selecting_user_query)) {
    mysqli_stmt_bind_param($selecting_user_stmt, 'si', $email, $registeration_source);
    mysqli_stmt_execute($selecting_user_stmt);

    $selecting_user_stmt_result = mysqli_stmt_get_result($selecting_user_stmt);

    if (mysqli_num_rows($selecting_user_stmt_result) > 0) {
      $user_data = mysqli_fetch_assoc($selecting_user_stmt_result);
      if ($user_data['Active'] == 0) {
        return "Sorry, Your Accont Has Been Blocked !";
      }

      if (password_verify($password, $user_data['password'])) {
        $admin_access = $user_data['role'];
        if ($admin_access == 'admin') {
          $_SESSION['admin_access'] = $admin_access;
        }
        $_SESSION['loggedin'] = true;
        $_SESSION['name']     = $user_data['username'];
        $_SESSION['userid']   = $user_data['id'];
        return 'loggedin';
      } else {
        return 'Incorect password';
      }
    } else {
      return 'No record found in the database';
    }
  } else {
    return 'query does not prepared';
  }
}


// new password backend code /
/**
 * Update user password based on the provided verification token, new password, and confirm password.
 *
 * @param array $args An associative array containing verify_token, new_password, and confirm_new_password.
 * @return string The result of the password update attempt.
 */
function updatepassword($args)
{
  // Establish a database connection
  $connection   = connect();
  // Extract input parameters from the $args array
  $verify_token = $args['verify_token'];
  $newpasword   = $args['new_password'];
  $confirmpass  = $args['confirm_new_passsword'];


  // Escape special characters to prevent SQL injection
  $verify_token = mysqli_real_escape_string($connection, $verify_token);
  $newpasword   = mysqli_real_escape_string($connection, $newpasword);
  $confirmpass  = mysqli_real_escape_string($connection, $confirmpass);

  // Check if verify_token is not empty
  if (!empty($verify_token)) {
    // Check if new password or confirm password is not empty
    if (!empty($newpasword) || !empty($confirmpass)) {
      // Set status to 1 for active users
      $status = 1;

      // Select user based on verify_token and status
      $selectuser     = "SELECT verify_token FROM users WHERE verify_token = ? AND `Registeration_source` = ?";
      if ($stmt        = mysqli_prepare($connection, $selectuser)) {
        mysqli_stmt_bind_param($stmt, 'si', $verify_token, $status);
        mysqli_stmt_execute($stmt);

        // Get the result of the executed statement
        $result = mysqli_stmt_get_result($stmt);
        // Check if user with the given verify_token and status exists
        if (mysqli_num_rows($result) > 0) {
          // Check if new password matches the confirm password
          if ($newpasword == $confirmpass) {
            // Hash the new password
            $hash = password_hash($newpasword, PASSWORD_DEFAULT);
            // Update user password based on verify_token and status
            $updatepassword = "UPDATE users set `password` = ? WHERE verify_token = ? AND `Registeration_source` = ? limit 1";
            if ($udpatepassstmt = mysqli_prepare($connection, $updatepassword)) {
              mysqli_stmt_bind_param($udpatepassstmt, 'ssi', $hash, $verify_token, $status);
              // Execute the update password statement
              if (mysqli_stmt_execute($udpatepassstmt)) {
                // Generate a new verification token
                $newtoken = md5(rand()) . "funda";
                // Update user's verify_token to the new token
                $updatetonewtoken = "UPDATE users set verify_token= ? WHERE verify_token = ? AND `Registeration_source` = ? limit 1";
                if ($updatatokenstmt = mysqli_prepare($connection, $updatetonewtoken)) {
                  mysqli_stmt_bind_param($updatatokenstmt, 'ssi', $newtoken, $verify_token, $status);
                  mysqli_stmt_execute($updatatokenstmt);
                } else {
                  return 'update token query does not prepared';
                }  // Destroy the session
                session_destroy();
                // Return success message
                return 'password updated successully';
              } else {
                return 'did not update passowrd something went wrong';
              }
            } else {
              return 'update password query does not preapared';
            }
          } else {
            return 'passowrd and confirm does not match';
          }
        } else {
          return 'invalid token';
        }
      } else {
        return 'verifying user query does not prepared';
      }
    } else {
      return 'all fields required';
    }
  } else {
    return 'verify token required';
  }
}
// privacy policy update backend code 
/**
 * Update privacy policy content in the database.
 *
 * @param array $_POST_REQUEST An associative array containing form data.
 * @return string The result of the update attempt.
 */
function updatepagesdb($page_name, $mini_heading, $page_url, $heading_desc, $main_text, $page_icon, $page_id, $page_status, $page_previous_image)
{

  // Define the directory for uploading images.
  $imagesdirectory = '../uploads/images/';

  // Check if the directory is writable.
  $write_able_status = isDirectoryWritable_cat($imagesdirectory);
  if ($write_able_status) {
    return "The directory is not writable or does not exist.";
  }
  if (empty($page_name) || empty($mini_heading) || empty($heading_desc) || empty($main_text) || empty($page_url)) {
    return "missing fields";
  }

  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }

  $page_icon = $page_icon;

  $connection   = connect();
  $selecing_sql = "SELECT * FROM `admin_pages` WHERE `page_url` = '$page_url' AND `page_id` <> '$page_id'";
  $selecing_sql_result = mysqli_query($connection, $selecing_sql);
  if (mysqli_num_rows($selecing_sql_result) > 0) {
    return "url already exists";
  }
  $page_name = mysqli_real_escape_string($connection, $page_name);
  $mini_heading = mysqli_real_escape_string($connection, $mini_heading);
  $heading_desc = mysqli_real_escape_string($connection, $heading_desc);
  $main_text    = mysqli_real_escape_string($connection, $main_text);
  $page_url    = mysqli_real_escape_string($connection, $page_url);
  $main_text    = mysqli_real_escape_string($connection, $main_text);
  $page_previous_image    = mysqli_real_escape_string($connection, $page_previous_image);
  $page_id    = mysqli_real_escape_string($connection, $page_id);

  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "Plesse login as admin first";
  }

  // Check if the file input is not empty and there is no upload error
  if (!empty($_FILES['page_icon']['name']) && $_FILES['page_icon']['error'] == UPLOAD_ERR_OK) {
    $page_icon_name = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $icon_dir = '../uploads/images/';
    $icon = $page_icon_name . ".png";
    $icon_target = $icon_dir . $icon;

    if (isset($page_previous_image)) {
      // Delete the previous image
      $imagefilepath = '../uploads/images/' . "$page_previous_image";
      if (file_exists($imagefilepath)) {
        unlink($imagefilepath);
      }
      // Move the uploaded file to the target directory
      if (move_uploaded_file($_FILES['page_icon']['tmp_name'], $icon_target)) {
        // Update the database with the new file name
        $inserting_data_sql = "UPDATE `admin_pages` 
      SET 
          `page_name` = '$page_name',
          `page_mini_heading` = '$mini_heading',
          `page_heading_desc` = '$heading_desc',
          `page_main_text` = '$main_text',
          `page_url` = '$page_url',
          `page_img` = '$icon',
          `page_status` = '$page_status' 
      WHERE 
          `admin_pages`.`page_id` = $page_id";

        if (mysqli_query($connection, $inserting_data_sql)) {
          return "Data updated Successfully !";
        } else {
          return "Something Went Wrong Please Try Later";
        }
      }
    } else {
      return "File upload failed";
    }
  } else {
    // Update the database without changing the image
    $inserting_data_sql = "UPDATE `admin_pages` 
      SET 
          `page_name` = '$page_name',
          `page_mini_heading` = '$mini_heading',
          `page_heading_desc` = '$heading_desc',
          `page_main_text` = '$main_text',
          `page_url` = '$page_url',
          `page_status` = '$page_status' 
      WHERE 
          `admin_pages`.`page_id` = $page_id";

    if (mysqli_query($connection, $inserting_data_sql)) {
      return "Data updated Successfully !";
    } else {
      return "Something Went Wrong Please Try Later";
    }
  }
}


// post page backend code 
/**
 * Uploads a video file and its thumbnail to the server and inserts corresponding data into the database.
 *
 * @param array $videofile The video file uploaded via the form.
 * @param array $video_thumbnail The thumbnail image uploaded via the form.
 * @param string $video_title The title of the video.
 * @param string $video_description The description of the video.
 * @param string $duration The duration of the video.
 * @param string $category The category of the video.
 * @return string The result of the upload and insertion process.
 */
function postdb_videos($videofile, $video_thumbnail, $video_title, $video_description, $duration, $category)
{
  // Check if admin permissions are enabled
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  // Establish a database connection
  $connection            = connect();
  // Extract input parameters from the function arguments
  $videofile             = $videofile;
  $video_thumbnail       = $video_thumbnail;
  $video_title           = $video_title;
  $video_description     = $video_description;
  $duration              = $duration;
  $category              = $category;


  // Escape special characters to prevent SQL injection
  $video_title           = mysqli_real_escape_string($connection, $video_title);
  $video_description     = mysqli_real_escape_string($connection, $video_description);
  $duration              = mysqli_real_escape_string($connection, $duration);
  $category              = mysqli_real_escape_string($connection, $category);
  // Check if user is logged in
  if (isset($_SESSION['loggedin'])) {
    $uploadby = $_SESSION['userid'];
  } else {
    return 'please login first';
  }
  // Check for missing fields
  if (empty($videofile) || empty($video_thumbnail) || empty($video_title) || empty($video_description) || empty($category)) {
    return "missing fields";
  }
  // Check if directories are writable
  $imagesdirectry = '../uploads/images/';
  $videodirectry = '../uploads/videos/';
  $write_able_status = isDirectoryWritable($imagesdirectry, $videodirectry);
  if ($write_able_status) {
    return "The directory is not writable or does not exist.";
  }

  $video_title_with_hyphens = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($video_title));


  $video_title_with_hyphens = str_replace(['- ', ' -', '| ', ' ', ':', ',', '&#039;', '|', '?', '#', '%'], ['', '', '', '-', '', '', '', '', '', '', ''], strtolower($video_title));

  // escaping the string 
  $video_title_with_hyphens = mysqli_real_escape_string($connection, $video_title_with_hyphens);

  // $video_url = strlen($video_url) > 60 ? substr($video_url, 0, 60) . "..." : $video_url;

  // Fetch video settings from the database
  $selecting_video_setting_sql = "SELECT * FROM `videosettings` WHERE `id` = 1";
  $selecting_video_setting_sql_result = mysqli_query($connection, $selecting_video_setting_sql);
  $videosetttings_data = mysqli_fetch_assoc($selecting_video_setting_sql_result);
  // Get video size limit and disable/enable status
  $fileSize = $videosetttings_data['video-size'];
  $disable_enable_permisson = $videosetttings_data['disable_enable_status'];
  // Check if the action is temporarily disabled
  if ($disable_enable_permisson == "0") {
    return "Sorry This Action Is Temporary Disable !";
  }


  // Convert the maximum file size to bytes
  $maxFileSizeHumanReadable = $fileSize;
  $maxFileSize = convertToBytes($maxFileSizeHumanReadable, 'MB');

  // Check if the video file size exceeds the limit
  $uploading_file = $videofile['size']; // Get the file size in bytes
  if ($uploading_file > $maxFileSize) {
    return "File size is too large. Please upload a smaller video.";
  } // Check if video and thumbnail uploads are successful
  if ($videofile['error'] === 0 && $video_thumbnail['error'] === 0) {
    $watch_id_first_value = str_pad(mt_rand(0, 999999), 9, '0', STR_PAD_LEFT);
    $watch_id_second_value = str_pad(mt_rand(0, 999999), 9, '0', STR_PAD_LEFT);
    $watchid = $watch_id_first_value . "_" . $watch_id_second_value;
    // Set upload directories and file names
    $vidoeuploadDir = '../uploads/videos/';
    // $videoName = uniqid() . '_' . $videofile['name'];
    $videoName = uniqid() . ".mp4";
    $videotagetfile = $vidoeuploadDir . $videoName;

    $thumbnailuploadDir = '../uploads/images/';
    // $bannername_thumnail = uniqid() . '_' . $video_thumbnail['name'];
    $bannername_thumnail = uniqid() . ".jpg";
    $thumbnailtargetfile = $thumbnailuploadDir . $bannername_thumnail;
    // Move uploaded files to the target directories
    if (move_uploaded_file($videofile['tmp_name'], $videotagetfile) && move_uploaded_file($video_thumbnail['tmp_name'], $thumbnailtargetfile)) {
      // Check the status returned by the database insertion
      $status = postdb_videos_insert($watchid, $videoName, $uploadby, $bannername_thumnail, $video_title, $video_description, $duration, $category, $video_title_with_hyphens, $connection);
      if ($status === "data inserted succesfully") {
        return "successfully inserted";
      } else if ($status === "something went wrong please try later") {
        return "something went wrong please try later";
      } else if ($status === "something went wrong please try later .") {
        return "something went wrong please try later .";
      }
    } else {
      return "Error uploading the video.";
    }
  } else {
    return "Error: Failed";
  }
}
// Function to check if directories are writable
function isDirectoryWritable($directory, $videodirectry)
{
  if (!is_dir($directory) || !is_writable($directory) || !is_dir($videodirectry) || !is_writable($videodirectry)) {
    return true;
  }
}
// Function to insert data into the database
function postdb_videos_insert($watchid, $videoName, $uploadby, $bannername_thumnail, $video_title, $video_description, $duration, $category, $video_url, $connection)
{
  $query = "INSERT INTO `videos` (`watch_id`, `video_name`, `uploadby`, `video_thumbnail`, `video_title`,
    `video_desc`, `duration`, `category`, `video_status`, `video_url`) VALUES (?,?,?,?,?,?,?,?,?,?)";
  $status = 1;
  if ($stmt = mysqli_prepare($connection, $query)) {
    mysqli_stmt_bind_param($stmt, 'ssissssiis', $watchid, $videoName, $uploadby, $bannername_thumnail, $video_title, $video_description, $duration, $category, $status, $video_url);
    mysqli_stmt_execute($stmt);

    if (mysqli_affected_rows($connection)) {
      return 'data inserted succesfully';
    } else {
      return "something went wrong please try later";
    }
  } else {
    return "something went wrong please try later .";
  }
}
// Function to convert human-readable file size to bytes
function convertToBytes($size, $defaultUnit = 'B')
{
  $number = (int) $size;
  $defaultUnit = strtoupper($defaultUnit);

  switch ($defaultUnit) {
    case "KB":
      return $number * 1024;
    case "MB":
      return $number * 1024 * 1024;
    case "GB":
      return $number * 1024 * 1024 * 1024;
    case "TB":
      return $number * 1024 * 1024 * 1024 * 1024;
    default:
      return $number;
  }
}


// all catetories options function 
function fetchingoptions()
{
  $connection = connect();
  $cat_sql = "SELECT * FROM `categories`";
  $cat_sql_result = mysqli_query($connection, $cat_sql);

  if (!$cat_sql_result) {
    // Handle the query error (e.g., log or return an error message)
    return [];
  }

  $list = [];
  while ($data = mysqli_fetch_assoc($cat_sql_result)) {
    $list[] = $data;
  }

  return $list;
}

// register user from admin page backend code 
/**
 * Register a user or admin based on the provided arguments.
 *
 * @param array $args User registration information.
 * @return string Success or error message.
 */

function reg_admin_user_validation($args)
{
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  $connection = connect();

  $name               = $args['name'];
  $lastname           = $args['lastname'];
  $email              = $args['email'];
  $password           = $args['password'];
  $confirmpassword    = $args['confirmpassword'];
  $role               = $args["role"];

  if ($role === "user") {
    $role = 'user';
    // Process user registration here
  } elseif ($role === "admin") {
    $role = 'admin';
    // Process admin registration here
  }

  if (empty($name) || empty($lastname) || empty($email) || empty($password) || empty($confirmpassword) || empty($role)) {
    return 'missing fields';
  }
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "please login first";
  }



  $name               =  mysqli_real_escape_string($connection, $name);
  $lastname           =  mysqli_real_escape_string($connection, $lastname);
  $email              =  mysqli_real_escape_string($connection, $email);
  $password           =  mysqli_real_escape_string($connection, $password);
  $confirmpassword    =  mysqli_real_escape_string($connection, $confirmpassword);
  $role               =  mysqli_real_escape_string($connection, $role);

  $registeration_source  =  1;

  $query   =  "SELECT * FROM `users` Where `user_email` = ? AND `Registeration_source` = ?";
  if ($stmt  = mysqli_prepare($connection, $query)) {
    mysqli_stmt_bind_param($stmt, 'si', $email, $registeration_source);
    mysqli_stmt_execute($stmt);


    $queryresults = mysqli_stmt_get_result($stmt);


    if (mysqli_num_rows($queryresults) > 0) {
      return 'Email Already Exists';
    } else {
      $status =  reg_admin_user_validation_signup($name, $lastname, $email, $password, $confirmpassword, $role);
      if ($status === true) {
        return 'account created succesfully';
      }
      if ($status === 'data not inserted') {
        return 'data does not insert in the database';
      }
      if ($status === 'insert query does not prepared') {
        return 'data does not insert in the database';
      }
      if ($status === 'password does not match') {
        return 'password does not match';
      }
    }
  } else {
    return 'query does not prepared';
  }
}


function reg_admin_user_validation_signup($name, $lastname, $email, $password, $confirmpassword, $role)
{
  $connection  = connect();
  if ($password == $confirmpassword) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $verifytoken = md5(rand());
    $active_status = 1;
    $registeration_source = 1;
    $profile_image = "profile.png";
    $insertsql = "INSERT INTO `users` (`username`, `last_name`, `user_email`, `password`, `role`,  `Active`, `Registeration_source`, `Verify_token`, `user_profile`) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    if ($statement = mysqli_prepare($connection, $insertsql)) {
      mysqli_stmt_bind_param($statement, 'sssssiiss', $name, $lastname, $email, $hash, $role, $active_status,  $registeration_source, $verifytoken, $profile_image);
      mysqli_stmt_execute($statement);

      mysqli_stmt_get_result($statement);

      if (mysqli_affected_rows($connection)) {
        return true;
      } else {
        return 'data not inserted';
      }
      mysqli_stmt_close($statement);
    } else {
      return 'insert query does not prepared';
    }
  } else {
    return 'password does not match';
  }
}


/**
 * Validates and processes normal user registration.
 *
 * @param array $args User registration data.
 * @return string Success or error message.
 */
function normal_user_signup_validaton($args)
{
  $connection = connect();
  // Extract input parameters from the $args array
  $name               = $args['name'];
  $lastname           = $args['lastname'];
  $email              = $args['email'];
  $password           = $args['password'];
  $confirmpassword    = $args['confirmpassword'];


  // Check for missing fields
  if (empty($name) || empty($lastname) || empty($email) || empty($password) || empty($confirmpassword)) {
    return 'missing fields';
  }


  // Escape special characters to prevent SQL injection
  $name               =  mysqli_real_escape_string($connection, $name);
  $lastname           =  mysqli_real_escape_string($connection, $lastname);
  $email              =  mysqli_real_escape_string($connection, $email);
  $password           =  mysqli_real_escape_string($connection, $password);
  $confirmpassword    =  mysqli_real_escape_string($connection, $confirmpassword);
  // Set the default registration source
  $registeration_source  =  1;
  // Check if the email already exists in the database for the specified registration source
  $query   =  "SELECT * FROM `users` Where `user_email` = ? AND `Registeration_source` = ?";
  if ($stmt  = mysqli_prepare($connection, $query)) {
    mysqli_stmt_bind_param($stmt, 'si', $email, $registeration_source);
    mysqli_stmt_execute($stmt);

    $queryresults = mysqli_stmt_get_result($stmt);
    // Check if the email already exists
    if (mysqli_num_rows($queryresults) > 0) {
      return 'Email Already Exists';
    } else {
      // Call the signupuser function to create a new account
      $status = normal_signup($name, $lastname, $email, $password, $confirmpassword);
      if ($status === true) {
        return 'account created succesfully';
      }
      // Check the status returned by the signupuser function
      if ($status === 'data not inserted') {
        return 'data does not insert in the database';
      }
      if ($status === 'insert query does not prepared') {
        return 'data does not insert in the database';
      }
      if ($status === 'password does not match') {
        return 'password does not match';
      }
    }
  } else {
    // Return a message if the query was not prepared
    return 'query does not prepared';
  }
}


function normal_signup($name, $lastname, $email, $password, $confirmpassword)
{
  // Establish a database connection
  $connection  = connect();
  // Check if the entered password matches the confirmed password
  if ($password == $confirmpassword) {
    // Hash the password using the default algorithm
    $hash = password_hash($password, PASSWORD_DEFAULT);
    // Generate a random verification token
    $verifytoken = md5(rand());
    // Set default user role to "user"
    $role = "user";
    // Set user account active status to 1 (active)
    $active_status = 1;
    // Set registration source to 1 (assuming 1 represents a specific source)
    $registeration_source = 1;
    $user_profile = "profile.png";
    // SQL query to insert user data into the 'users' table
    $insertsql = "INSERT INTO `users` (`username`, `last_name`, `user_email`, `password`, `role`,  `Active`, `Registeration_source`, `Verify_token`, `user_profile`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    if ($statement = mysqli_prepare($connection, $insertsql)) {
      // Prepare the SQL statement
      mysqli_stmt_bind_param($statement, 'sssssiiss', $name, $lastname, $email, $hash, $role, $active_status,  $registeration_source, $verifytoken, $user_profile);
      mysqli_stmt_execute($statement);

      mysqli_stmt_get_result($statement);
      // / Check if the insertion was successful
      if (mysqli_affected_rows($connection)) {
        return true;
      } else {
        // Return a message if data was not inserted
        return 'data not inserted';
      }
      mysqli_stmt_close($statement);
    } else {
      // Return a message if the insert query was not prepared
      return 'insert query does not prepared';
    }
  } else {
    // Return a message if passwords do not match
    return 'password does not match';
  }
}

// search page backend code 
/**
 * Get the search query parameter from the URL and sanitize it.
 *
 * @return string|null The sanitized search query or null if not found.
 */
function Showingresultsfor()
{
  // Establish a database connection
  $connection = connect();

  // Check if the 'Search' parameter is set in the URL
  if (isset($_GET['search'])) {
    // Get the search query from the URL
    $Showing_result_for = $_GET['search'];

    // Sanitize the search query
    $Showing_result_for = senitizingdata($Showing_result_for);
    $Showing_result_for = mysqli_real_escape_string($connection, $Showing_result_for);

    // Return the sanitized search query
    return $Showing_result_for;
  }

  // Return null if 'Search' parameter is not set
  return null;
}


/**
 * Fetches search data from the database based on the search query.
 *
 * @return array|null Array of search results or null if no results found.
 */
function FetchingSearchData()
{
  // Establish a database connection
  $connection = connect();

  // Get the sanitized search query using the Showingresultsfor function
  $searhed = Showingresultsfor();

  // SQL query to fetch search results from the 'videos' table
  $Searchingdata_sql = "SELECT * FROM `videos` 
    WHERE MATCH (video_title, video_desc) AGAINST('$searhed' IN BOOLEAN MODE) 
    AND `video_status` != '0'
    ORDER BY upload_time DESC 
    LIMIT 10";

  // Execute the SQL query
  $Searchingdata_sql_result = mysqli_query($connection, $Searchingdata_sql);

  // Check if there are results
  if (mysqli_num_rows($Searchingdata_sql_result) > 0) {
    $videosdata = [];

    // Loop through the search results
    while ($searcheddata = mysqli_fetch_assoc($Searchingdata_sql_result)) {
      $userid = $searcheddata['uploadby'];

      // Select user data based on the user ID
      $userSelecting_sql = "SELECT * FROM `users` WHERE id = $userid";
      $userSelecting_sql_run = mysqli_query($connection, $userSelecting_sql);
      $userdata = mysqli_fetch_assoc($userSelecting_sql_run);

      // Edit video title and description for display
      $video_title = $searcheddata['video_title'];
      $video_title_edit = strlen($video_title > 70) ? substr($video_title, 0, 70) . "..." : $video_title;

      $video_desc = $searcheddata['video_desc'];
      $video_desc_edit = strlen($video_desc > 120) ? substr($video_desc, 0, 120) . "..." : $video_desc;

      // Store the data in the result array
      $videosdata[] = [
        'searcheddata' => $searcheddata,
        'video_title_edit' => $video_title_edit,
        'userdata' => $userdata,
        'video_desc_edit' => $video_desc_edit
      ];
    }

    // Return the array of search results
    return $videosdata;
  }

  // Return null if no results found
  return null;
}

// user profile page backend code 
/**
 * Retrieves the user ID from the query parameters.
 *
 * @return int|null User ID if found in the query parameters, otherwise null.
 */
function userdata()
{
  // Check if 'profile_id' is set in the query parameters
  if (isset($_GET['profile_id'])) {
    // Retrieve and return the user ID
    $userid = $_GET['profile_id'];
    return $userid;
  }

  // Return null if 'profile_id' is not set
  return null;
}
/**
 * Checks if 'profile_id' is set in the query parameters and corresponds to an existing user.
 * Redirects to the index.php page if conditions are not met.
 */
function checkProfileId()
{
  // Check if 'profile_id' is set in the query parameters
  if (isset($_GET['profile_id'])) {
    // Check if 'profile_id' is empty
    if (empty($_GET['profile_id'])) {
      // Redirect to index.php if 'profile_id' is empty
      header("location: ../index");
    } else {
      $connection = connect();
      $userid = $_GET['profile_id'];

      // Select user data based on the retrieved 'profile_id'
      $cat_select_sql = "SELECT * FROM `users` WHERE `id` = '$userid'";
      $cat_select_sql_result = mysqli_query($connection, $cat_select_sql);

      // Check if a user with the specified 'profile_id' exists
      if (mysqli_num_rows($cat_select_sql_result) == 0) {
        // Redirect to index if no user is found
        header("location: ../index");
      }
    }
  } else {
    // Redirect to index if 'profile_id' is not set
    header("location: ../index");
  }
}

/**
 * Fetches the number of videos uploaded by a specific user.
 *
 * Retrieves the user ID from the 'profile_id' query parameter or session data.
 * Executes a SQL query to count the number of videos uploaded by the user.
 *
 * @return int The number of videos uploaded by the user.
 */
function FetchingUserVideos_num()
{
  $connection = connect();

  // Get the user ID from session or query parameter
  $uploadby = userdata();

  // Sanitize the input
  $num_videos_sql = "SELECT  * FROM `videos` WHERE `uploadby` = $uploadby";
  $num_videos_sql_result = mysqli_query($connection, $num_videos_sql);

  // Count the number of rows in the result set
  $number_rows = mysqli_num_rows($num_videos_sql_result);

  return $number_rows;
}



function FetcingVideos()
{

  $connection = connect();
  $uploadby = userdata();
  // senitzing input
  $FetchingVideos_Sql = "SELECT * FROM `videos` 
    WHERE `uploadby` = $uploadby
    AND `video_status` != '0'
    ORDER BY upload_time DESC 
    ";
  $FetchingVideos_Sql_result = mysqli_query($connection, $FetchingVideos_Sql);
  $videos_data = [];
  if (mysqli_num_rows($FetchingVideos_Sql_result) > 0) {
    while ($Videos_data = mysqli_fetch_assoc($FetchingVideos_Sql_result)) {
      $video_title = $Videos_data['video_title'];
      $video_title_edit = strlen($video_title > 60) ? substr($video_title, 0, 60) . ".." : $video_title;
      $videos_data[] = [
        'video_title_edit' => $video_title_edit,
        'Videos_data' => $Videos_data,
      ];
    }
    return $videos_data;
  }
}

/**
 * Fetches user data based on the user ID obtained from the session or query parameter.
 *
 * @return array|null User data as an associative array or null if user data is not found.
 */
function profileuserdata()
{
  $connection  = connect();

  // Get the user ID from session or query parameter
  $data = userdata();

  // Sanitize the input
  $user_sql = "SELECT  * FROM `users` WHERE `id` = $data";
  $user_sql_result = mysqli_query($connection, $user_sql);

  // Fetch user data as an associative array
  $userdata = mysqli_fetch_assoc($user_sql_result);

  return $userdata;
}

/**
 * Updates the user profile image for a specific user.
 *
 * @param array $profile_image The uploaded profile image file data.
 * @param int   $userid        The user ID.
 *
 * @return string A message indicating the result of the update operation.
 */

function updateprofileimage($profile_image, $userid)
{
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  $connection = connect();
  $profile_image = $profile_image;
  $userid = $userid;


  $userid = senitizingdata($userid);

  if (empty($profile_image) || empty($userid)) {
    return "Missing Fields";
  }
  if (!isset($_SESSION['loggedin'])) {
    return 'please login first';
  }
  $imagesdirectry = '../uploads/images/';
  $write_able_status = isDirectoryWritable_profile($imagesdirectry);
  if ($write_able_status) {
    return "The directory is not writable or does not exist.";
  }
  $user_selecting_sql = "SELECT * FROM `users` WHERE  `id` = '$userid'";
  $user_selecting_sql_result = mysqli_query($connection, $user_selecting_sql);
  if (mysqli_num_rows($user_selecting_sql_result) > 0) {
    $data = mysqli_fetch_assoc($user_selecting_sql_result);
    if ($data['user_profile'] != "profile.png") {
      $imagefilepath = '../uploads/images/' . $data['user_profile'] . '';
      if (file_exists("$imagefilepath")) {
        // Check if the file exists before attempting to delete it
        unlink("$imagefilepath");
        // return 'video deleted successfully';
      }
    }
    $profileiamgedir = '../uploads/images/';
    // $bannername_thumnail = uniqid() . '_' . $video_thumbnail['name'];
    $profileimage = uniqid() . ".jpg";
    $profiletarget = $profileiamgedir . $profileimage;

    if (move_uploaded_file($profile_image['tmp_name'], $profiletarget)) {
      $user_updating_sql = "UPDATE `users` SET `user_profile` = ? WHERE `users`.`id` = ?";
      if ($updating_stmt = mysqli_prepare($connection, $user_updating_sql)) {
        mysqli_stmt_bind_param($updating_stmt, 'si', $profileimage, $userid);
        if (mysqli_stmt_execute($updating_stmt)) {
          return "Data Updated Succesfully !";
        }
      } else {
        return "something went wrong please try later";
      }
    } else {
      return "something went wrong please try later";
    }
  } else {
    return "Invalid User !";
  }
}

/**
 * Checks if a directory is writable.
 *
 * @param string $directory The path to the directory.
 *
 * @return bool True if the directory is not a writable or does not exist, false otherwise.
 */
function isDirectoryWritable_profile($directory)
{
  if (!is_dir($directory) || !is_writable($directory)) {
    return true;
  }
}


// videos managements backend code admin 
/**
 * Fetches videos for a specific page from the database.
 *
 * @return array Array of video data and corresponding user data.
 */
function Fetchingallvidoes()
{
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
  $connection = connect();

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  $itemsPerPage = 10;
  $currentPage = senitizingdata($currentPage);
  $offset = ($currentPage - 1) * $itemsPerPage;

  $video_sql = "SELECT * FROM videos ORDER BY upload_time DESC LIMIT $offset, $itemsPerPage";
  $videos_sql_result = $connection->query($video_sql);

  $videosdata = [];
  while ($videos_data = mysqli_fetch_assoc($videos_sql_result)) {
    $uploadby_id = $videos_data['uploadby'];

    // Select user data based on uploadby_id
    $selectinguser_sql = "SELECT * FROM `users` WHERE id = $uploadby_id";
    $selectinguser_sql_result = mysqli_query($connection, $selectinguser_sql);

    $userdata = mysqli_fetch_assoc($selectinguser_sql_result);

    $videosdata[] = [
      'videosdata' => $videos_data,
      'usersdata' => $userdata,
    ];
  }

  return $videosdata;
}


// latest row when you update data from admin panel
function generateVideoTableRow($video_id)
{
  global $connection; // Assuming $connection is defined outside the function

  $html = "";
  $selecting_video_sql = "SELECT * FROM `videos` WHERE `video_id` = $video_id LIMIT 1";
  $selecting_video_sql_result = mysqli_query($connection, $selecting_video_sql);
  $videos_data = mysqli_fetch_assoc($selecting_video_sql_result);

  if ($videos_data['video_status'] == 0) {
    $videostatus = 'Private';
    $Designedbtn = '<span class="btn btn-danger py-0 px-1 font-weight-bold">' . $videostatus . '</span>';
  } else if ($videos_data['video_status'] == 1) {
    $videostatus = "Public";
    $Designedbtn = '<span class="btn btn-success py-0 px-1 font-weight-bold">' . $videostatus . '</span>';
  }

  $uploadby_id = $videos_data['uploadby'];
  $selectinguser_sql = "SELECT * FROM `users` WHERE id = $uploadby_id";
  $selectinguser_sql_result = mysqli_query($connection, $selectinguser_sql);

  $userdata = mysqli_fetch_assoc($selectinguser_sql_result);

  $html .= '<tr class="odd" id="videoid' . $videos_data['video_id'] . '">';
  $html .= '<td class="sorting_1">' . $videos_data['video_id'] . '</td>';
  $html .= '<td>';
  $html .= '<div class="col">';
  $html .= '<img src="../uploads/images/' . $videos_data['video_thumbnail'] . '" class="img-thumbnail custom-size d-block">';
  $html .= '</div>';
  $html .= '</td>';
  $html .= '<td class="align-middle">';
  $html .= '<p class="font-weight-bold text-s">' . $videos_data['video_title'] . '</p>';
  $html .= '</td>';
  $html .= '<td class="align-middle">';
  $html .= '<button class="btn btn-success py-0 px-1" type="button">' . $userdata['username'] . '</button>';
  $html .= '</td>';
  $html .= '<td class="align-middle">' . $videos_data['upload_time'] . '</td>';
  $html .= '<td class="align-middle">';
  $html .= '' . $Designedbtn . '';
  $html .= '</td>';
  $html .= '<td class="align-middle">';
  if ($videos_data['video_source'] ==  1) {
    $html .= '<span class="btn btn-danger py-0 px-1 font-weight-bold">Youtube Video</span>';
  } else {
    $html .= '<span class="btn btn-success py-0 px-1 font-weight-bold">Script Video</span>';
  }
  $html .= '</td>';
  $html .= '<td class="align-middle">';
  $html .= '<div class="d-flex align-items-center">';
  $html .= '<button class="btn btn-primary btn-icon-split btn-circle btn-sm align-items-center" data-toggle="modal" data-target="#Modalid' . $videos_data['video_id'] . '">';
  $html .= '<i class="fa-solid fa-pen-to-square"></i>';
  $html .= '</button> <button class="mx-2 btn btn-danger btn-icon-split btn-circle btn-sm align-items-center"  data-toggle="modal" data-target="#DeleteModalid' . $videos_data['video_id'] . '">';
  $html .= '<i class="fa-solid fa-trash"></i>';
  $html .= '</button>';
  $html .= '</div>';
  $html .= '</td>';
  $html .= '</tr>';

  return $html;
}
/**
 * Updates video data in the database.
 *
 * @param array $POST_REQUEST An array containing video data from the POST request.
 *
 * @return string A message indicating the result of the update operation.
 */
function updatingvidoesdata($POST_REQUEST)
{
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  $connection   = connect();

  $videoid     = $POST_REQUEST['videoid'];
  $video_title  = $POST_REQUEST['videotitle'];
  $video_thumbnail = $POST_REQUEST['videothumbnail'];
  $videocategory =      $POST_REQUEST['videocategory'];
  $videostatus =      $POST_REQUEST['videostatus'];
  $vidoe_desc =      $POST_REQUEST['video_desc'];


  $videoid     = mysqli_real_escape_string($connection, $videoid);
  $video_title  = mysqli_real_escape_string($connection, $video_title);
  $video_thumbnail = mysqli_real_escape_string($connection, $video_thumbnail);
  $vidoe_desc = mysqli_real_escape_string($connection, $vidoe_desc);


  $video_title_with_hyphens = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($video_title));


  $video_title_with_hyphens = str_replace(['- ', ' -', '| ', ' ', ':', ',', '&#039;', '|', '?', '#', '%'], ['', '', '', '-', '', '', '', '', '', '', ''], strtolower($video_title));
  // escaping the string 
  $video_title_with_hyphens = mysqli_real_escape_string($connection, $video_title_with_hyphens);

  if (!isset($_SESSION['loggedin'])) {
    return "please login first";
  }
  if (empty($videoid) || empty($video_title) || empty($video_thumbnail)) {
    return "missing fields";
  }

  $selecting_video_sql = "SELECT * FROM `videos` WHERE `video_id` = $videoid LIMIT 1";
  $selecting_video_sql_result = mysqli_query($connection, $selecting_video_sql);

  if (mysqli_num_rows($selecting_video_sql_result) > 0) {

    $updaing_data_sql = "UPDATE `videos` SET `video_title` = '$video_title', `video_thumbnail` = '$video_thumbnail' ,
     `category` = '$videocategory', `video_status` = '$videostatus',`video_url` = '$video_title_with_hyphens', `video_desc` = '$vidoe_desc' WHERE `videos`.`video_id` = $videoid";
    if (mysqli_query($connection, $updaing_data_sql)) {
      return 'data inserted succesfully';
    } else {
      return 'an error occured';
    }
  } else {
    return 'no user found in the database';
  }
}
/**
 * Deletes a video and its associated files from the database.
 *
 * @param int $videoid The ID of the video to be deleted.
 *
 * @return string A message indicating the result of the delete operation.
 */
function Deleting_video_function($videoid)
{
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }

  if (!isset($_SESSION['loggedin'])) {
    return "please login first";
  }

  // Define the directory for uploading images.
  $imagesdirectory = '../uploads/images/';
  $videodirectry = '../uploads/videos/';
  // Check if the directory is writable.
  $write_able_status = isDirectoryWritable_cat($imagesdirectory);
  $write_able_status_video_dir = isDirectoryWritable_cat($videodirectry);
  if ($write_able_status || $write_able_status_video_dir) {
    return "The directory is not writable or does not exist.";
  }
  $connection = connect();
  $videoid = $videoid;

  if (empty($videoid)) {
    return 'missing fields';
  }
  $videoid = senitizingdata($videoid);

  $selecting_video_sql = "SELECT * FROM `videos` WHERE `video_id` = $videoid LIMIT 1";
  $selecting_video_sql_result = mysqli_query($connection, $selecting_video_sql);
  $videodata = mysqli_fetch_assoc($selecting_video_sql_result);
  if (mysqli_num_rows($selecting_video_sql_result) > 0) {
    $delete_video_sql = "DELETE FROM `videos` WHERE `videos`.`video_id` = $videoid";
    if (mysqli_query($connection, $delete_video_sql)) {
      $videoFilePath = '../uploads/videos/' . $videodata['video_name'] . '';
      $video_thumbnail = '../uploads/images/' . $videodata['video_thumbnail'] . '';
      if (file_exists($video_thumbnail) || file_exists($videoFilePath)) {
        // Check if the file exists before attempting to delete it
        if ($videodata['video_thumbnail'] !== "removed.jpg") {
          if (file_exists($video_thumbnail)) {
            unlink($video_thumbnail);
          }
        }
        if (file_exists($videoFilePath)) {
          unlink($videoFilePath);
        }
        return 'video deleted successfully';
      } else {
        return "something went wrong please try later";
      }
    } else {
      return 'an error accured';
    }
  } else {
    return 'no record found in the database';
  }
}

/**
 * Calculates pagination information for videos.
 *
 * @return array An array containing currentPage and totalPages.
 */
function calculatePaginationInfo_videos()
{
  $connection = connect();
  $itemsPerPage = 10;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  // Query to get the total number of videos
  $sql = "SELECT COUNT(*) AS total FROM videos";
  $result = $connection->query($sql);
  $row = $result->fetch_assoc();

  // Calculate total pages based on total videos and items per page
  $totalPages = ceil($row['total'] / $itemsPerPage);

  $connection->close();

  return [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages
  ];
}

function calculatePaginationInfo_videos_homepage()
{
  $connection = connect();
  $itemsPerPage = 12;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  // Query to get the total number of videos
  $sql = "SELECT COUNT(*) AS total FROM videos WHERE `video_status` != 0";
  $result = $connection->query($sql);
  $row = $result->fetch_assoc();

  // Calculate total pages based on total videos and items per page
  $totalPages = ceil($row['total'] / $itemsPerPage);

  $connection->close();

  return [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages
  ];
}
function calculatePaginationInfo_user_profile_page()
{
  $connection = connect();
  $itemsPerPage = 12;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  // Query to get the total number of videos
  $sql = "SELECT COUNT(*) AS total FROM videos WHERE `video_status` != 0";
  $result = $connection->query($sql);
  $row = $result->fetch_assoc();

  // Calculate total pages based on total videos and items per page
  $totalPages = ceil($row['total'] / $itemsPerPage);

  $connection->close();

  return [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages
  ];
}
function calculatePaginationInfo_categories_page()
{
  $connection = connect();
  $itemsPerPage = 12;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  // Query to get the total number of videos
  $sql = "SELECT COUNT(*) AS total FROM videos WHERE `video_status` != 0";
  $result = $connection->query($sql);
  $row = $result->fetch_assoc();

  // Calculate total pages based on total videos and items per page
  $totalPages = ceil($row['total'] / $itemsPerPage);

  $connection->close();

  return [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages
  ];
}


// home page backend dta 
// fetching all the vidoes from database 
/**
 * Fetches video data from the database.
 *
 * @return array An array containing video data, including user information and formatted upload time.
 */
function Fetching_videos_home_page()
{
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
  $connection = connect();

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  $itemsPerPage = 12;
  $currentPage = senitizingdata($currentPage);
  $offset = ($currentPage - 1) * $itemsPerPage;

  $videos_sql = "SELECT * FROM videos WHERE `video_status` != 0 ORDER BY upload_time DESC LIMIT $offset, $itemsPerPage";
  $videos_sql_result = $connection->query($videos_sql);

  $videos_data = [];

  // Loop through each video in the result set.
  while ($videodata = mysqli_fetch_assoc($videos_sql_result)) {
    // Retrieve the user ID who uploaded the video.
    $id = $videodata['uploadby'];

    // SQL query to select user information based on the user ID.
    $uploadby_sql = "SELECT * FROM `users` WHERE id = $id";

    // Execute the user information query.
    $uploadby_sql_result = mysqli_query($connection, $uploadby_sql);

    // Extract video title and truncate if necessary.
    $video_title = $videodata['video_title'];
    $video_title_edit = strlen($video_title) > 60 ? substr($video_title, 0, 60) . "..." : $video_title;

    // Fetch user information for the uploader.
    $uploadby_user = mysqli_fetch_assoc($uploadby_sql_result);

    // Calculate the time ago since the video was uploaded.
    $uploadtime = $videodata['upload_time'];
    $timeAgo = calculateTimeAgo($uploadtime);

    // Store video data in the array.
    $videos_data[] = [
      'uploadby' => $uploadby_user,
      'videodata' => $videodata,
      'video_title_edit' => $video_title_edit,
      'timeAgo' => $timeAgo,
      // Add more fields as needed
    ];
  }

  return $videos_data;
}

function Fetching_videos_user_profile_page()
{
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
  $connection = connect();
  $uploadby = userdata();

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  $itemsPerPage = 12;
  $currentPage = senitizingdata($currentPage);
  $offset = ($currentPage - 1) * $itemsPerPage;

  $videos_sql = "SELECT * FROM `videos` 
  WHERE `uploadby` = $uploadby
  AND `video_status` != '0'
  ORDER BY upload_time DESC LIMIT $offset, $itemsPerPage";
  $videos_sql_result = $connection->query($videos_sql);

  $videos_data = [];

  // Loop through each video in the result set.
  while ($videodata = mysqli_fetch_assoc($videos_sql_result)) {
    // Retrieve the user ID who uploaded the video.
    $id = $videodata['uploadby'];

    // SQL query to select user information based on the user ID.
    $uploadby_sql = "SELECT * FROM `users` WHERE id = $id";

    // Execute the user information query.
    $uploadby_sql_result = mysqli_query($connection, $uploadby_sql);

    // Extract video title and truncate if necessary.
    $video_title = $videodata['video_title'];
    $video_title_edit = strlen($video_title) > 60 ? substr($video_title, 0, 60) . "..." : $video_title;

    // Fetch user information for the uploader.
    $uploadby_user = mysqli_fetch_assoc($uploadby_sql_result);

    // Calculate the time ago since the video was uploaded.
    $uploadtime = $videodata['upload_time'];
    $timeAgo = calculateTimeAgo($uploadtime);

    // Store video data in the array.
    $videos_data[] = [
      'uploadby' => $uploadby_user,
      'Videos_data' => $videodata,
      'video_title_edit' => $video_title_edit,
      'timeAgo' => $timeAgo,
      // Add more fields as needed
    ];
  }

  return $videos_data;
}


// categoires page data 
/**
 * Fetches videos for a specific category on the homepage.
 *
 * @return array|false An array containing video data or false if the category does not exist.
 */
function fetching_videos_current_category_page()
{
  // Check if the 'category' parameter is set in the URL.
  if (isset($_GET['category'])) {
    // Establish a database connection.
    $connection = connect();

    // Initialize variables.
    $video_status = 0;
    $category = $_GET['category'];

    // SQL query to select the category based on the category name.
    $cat_select_sql = "SELECT * FROM `categories` WHERE `categorie_url` = '$category' limit 1";
    $cat_select_sql_result = mysqli_query($connection, $cat_select_sql);

    // Check if the category exists.
    if (mysqli_num_rows($cat_select_sql_result) > 0) {
      $cat_data = mysqli_fetch_assoc($cat_select_sql_result);
      $cat_id = $cat_data['cat_id'];

      $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
      $connection = connect();

      // Check if $currentPage is numeric
      if (!is_numeric($currentPage)) {
        // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
        $currentPage = 1;
      }

      $itemsPerPage = 12;
      $currentPage = senitizingdata($currentPage);
      $offset = ($currentPage - 1) * $itemsPerPage;

      // SQL query to select videos for the specified category.
      $selecting_video_sql = "SELECT * FROM `videos` WHERE `category` = '$cat_id' AND 
      `video_status` != '$video_status' LIMIT $offset, $itemsPerPage";
      $selecting_video_sql_result = mysqli_query($connection, $selecting_video_sql);

      // Initialize an array to store video data.
      $videos_data = [];

      // Loop through each video in the result set.
      while ($videodata = mysqli_fetch_assoc($selecting_video_sql_result)) {
        // Retrieve the user ID who uploaded the video.
        $id = $videodata['uploadby'];

        // SQL query to select user information based on the user ID.
        $uploadby_sql = "SELECT * FROM `users` WHERE id = $id";

        // Execute the user information query.
        $uploadby_sql_result = mysqli_query($connection, $uploadby_sql);

        // Extract video title and truncate if necessary.
        $video_title = $videodata['video_title'];
        $video_title_edit = strlen($video_title) > 60 ? substr($video_title, 0, 60) . "..." : $video_title;

        // Fetch user information for the uploader.
        $uploadby_user = mysqli_fetch_assoc($uploadby_sql_result);

        // Calculate the time ago since the video was uploaded.
        $uploadtime = $videodata['upload_time'];
        $timeAgo = calculateTimeAgo($uploadtime);

        // Store video data in the array.
        $videos_data[] = [
          'uploadby' => $uploadby_user,
          'videodata' => $videodata,
          'video_title_edit' => $video_title_edit,
          'timeAgo' => $timeAgo,
          // Add more fields as needed
        ];
      }

      // Return the array containing video data.
      return $videos_data;
    } else {
      header("location: ../index");
    }
  } else {
    header("location: ../index");
  }
}



// home page backend dta 
// fetching all the vidoes from database 
/**
 * Fetches video data from the database.
 *
 * @return array An array containing video data, including user information and formatted upload time.
 */
function Fetchingvideos()
{
  // Establish a database connection.
  $connection = connect();

  // SQL query to select videos with a status other than '0', ordered by upload time in descending order, and limit the result to 20.
  $videos_sql = "SELECT * FROM `videos` 
        WHERE `video_status` != '0' 
        ORDER BY upload_time DESC 
        LIMIT 20;";

  // Execute the SQL query.
  $videos_sql_result = mysqli_query($connection, $videos_sql);

  // Initialize an array to store video data.
  $videos_data = [];

  // Loop through each video in the result set.
  while ($videodata = mysqli_fetch_assoc($videos_sql_result)) {
    // Retrieve the user ID who uploaded the video.
    $id = $videodata['uploadby'];

    // SQL query to select user information based on the user ID.
    $uploadby_sql = "SELECT * FROM `users` WHERE id = $id";

    // Execute the user information query.
    $uploadby_sql_result = mysqli_query($connection, $uploadby_sql);

    // Extract video title and truncate if necessary.
    $video_title = $videodata['video_title'];
    $video_title_edit = strlen($video_title) > 60 ? substr($video_title, 0, 60) . "..." : $video_title;

    // Fetch user information for the uploader.
    $uploadby_user = mysqli_fetch_assoc($uploadby_sql_result);

    // Calculate the time ago since the video was uploaded.
    $uploadtime = $videodata['upload_time'];
    $timeAgo = calculateTimeAgo($uploadtime);

    // Store video data in the array.
    $videos_data[] = [
      'uploadby' => $uploadby_user,
      'videodata' => $videodata,
      'video_title_edit' => $video_title_edit,
      'timeAgo' => $timeAgo,
      // Add more fields as needed
    ];
  }

  // Return the array containing video data.
  return $videos_data;
}






function calculatePaginationInfo_pages()
{
  $connection = connect();
  $itemsPerPage = 10;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Check if $currentPage is numeric
  if (!is_numeric($currentPage)) {
    // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
    $currentPage = 1;
  }

  // Query to get the total number of videos
  $sql = "SELECT COUNT(*) AS total FROM admin_pages";
  $result = $connection->query($sql);
  $row = $result->fetch_assoc();

  // Calculate total pages based on total videos and items per page
  $totalPages = ceil($row['total'] / $itemsPerPage);

  $connection->close();

  return [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages
  ];
}
/**
 * Inserts video settings into the database.
 *
 * @param array $args An array containing video settings data.
 *
 * @return string A message indicating the result of the insert or update operation.
 */

// Function to insert video settings into the database
function insertvideosettingsintodb($args)
{
  // Establish a database connection
  $connection = connect();

  // Check if admin permissions are enabled
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }

  // Retrieve size_type and videosize from the arguments
  $size_type = $args['size_type'];
  $videosize = $args['videosize'];

  // Check for missing fields
  if (empty($size_type) || empty($videosize)) {
    return 'missing Fields';
  }

  // Check if the user is logged in and has admin access
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "please login first";
  }

  // Sanitize data to prevent SQL injection
  $size_type = mysqli_real_escape_string($connection, $size_type);
  $videosize = mysqli_real_escape_string($connection, $videosize);

  // Select existing records from the videosettings table
  $seleting_sql = "SELECT * FROM `videosettings`";
  $seleting_sql_result = mysqli_query($connection, $seleting_sql);

  // Check if records exist
  if (mysqli_num_rows($seleting_sql_result) > 0) {
    // Update the existing record
    $update_sql = "UPDATE `videosettings` SET `video-size` = '$videosize' , video_size_type = '$size_type'";
    $update_sql_result = mysqli_query($connection, $update_sql);

    // Check if the update was successful
    if (mysqli_affected_rows($connection)) {
      return 'updated succesfully';
    } else {
      return 'updated succesfully';
    }
  } else {
    // Insert a new record if none exists
    $status = insertingdata($size_type, $videosize);

    // Check the status of the insertion
    if ($status === 'inserted successfully') {
      return 'successfully inserted';
    } else if ($status === 'something went wrong please try later') {
      return 'something went wrong please try later';
    }
  }
}

// Function to insert data into the videosettings table
function insertingdata($size_type, $videosize)
{
  // Establish a database connection
  $connection = connect();

  // SQL query to insert data into the videosettings table
  $inserting_sql = "INSERT INTO `videosettings` (`video_size_type`, `video-size`) VALUES ('$size_type', '$videosize')";

  // Execute the SQL query
  $inserting_sql_result = mysqli_query($connection, $inserting_sql);

  // Check if the insertion was successful
  if (mysqli_affected_rows($connection)) {
    return 'inserted successfully';
  } else {
    return 'something went wrong please try later';
  }
}


// Function to fetch video size from the videosettings table
function fetchingseize()
{
  // Establish a database connection
  $connection = connect();

  // SQL query to select data from videosettings table where id is 1
  $fetching_sql = "SELECT * FROM `videosettings` WHERE `id` = 1";

  // Execute the SQL query
  $fetching_sql_result = mysqli_query($connection, $fetching_sql);

  // Fetch the data as an associative array
  $data = mysqli_fetch_assoc($fetching_sql_result);

  // Extract the 'video-size' value from the fetched data
  $videosize = $data['video-size'];

  // Return the fetched video size
  return $videosize;
}


/**
 * Handles the backend code for video upload by an admin.
 *
 * @param array $videofile The uploaded video file.
 * @param array $video_thumbnail The uploaded video thumbnail.
 * @param string $video_title The title of the video.
 * @param string $video_description The description of the video.
 * @param string $category The category of the video.
 * @param string $duration The duration of the video.
 * @param int $active_status_video The active status of the video.
 *
 * @return string A message indicating the result of the video upload.
 */
function post_video_admin($videofile, $video_thumbnail, $video_title, $video_description, $category, $duration, $active_status_video)
{
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  $connection            = connect();
  $videofile             = $videofile;
  $video_thumbnail       = $video_thumbnail;
  $video_title           = $video_title;
  $video_description     = $video_description;
  $category              = $category;
  $duration              = $duration;
  $active_status_video              = $active_status_video;

  $video_title           = mysqli_real_escape_string($connection, $video_title);
  $video_description     = mysqli_real_escape_string($connection, $video_description);
  $category              = mysqli_real_escape_string($connection, $category);
  $duration              = mysqli_real_escape_string($connection, $duration);

  if (isset($_SESSION['loggedin'])) {
    $uploadby = $_SESSION['userid'];
  } else {
    return 'please login first';
  }

  $imagesdirectry = '../uploads/images/';
  $videodirectry = '../uploads/videos/';
  $write_able_status = isDirectoryWritable_admin_video($imagesdirectry, $videodirectry);
  if ($write_able_status) {
    return "The directory is not writable or does not exist.";
  }


  $selecting_video_setting_sql = "SELECT * FROM `videosettings` WHERE `id` = 1";
  $selecting_video_setting_sql_result = mysqli_query($connection, $selecting_video_setting_sql);
  $videosetttings_data = mysqli_fetch_assoc($selecting_video_setting_sql_result);

  $fileSize = $videosetttings_data['video-size'];
  $maxFileSizeHumanReadable = $fileSize;
  $maxFileSize = convertToBytes($maxFileSizeHumanReadable, 'MB');

  $uploading_file = $videofile['size']; // Get the file size in bytes
  if ($uploading_file > $maxFileSize) {
    return "File size is too large. Please upload a smaller video.";
  }

  if (empty($videofile) || empty($video_thumbnail) || empty($video_title) || empty($video_description) || empty($category)) {
    return "missing fields";
  }


  $video_title_with_hyphens = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($video_title));


  $video_title_with_hyphens = str_replace(['- ', ' -', '| ', ' ', ':', ',', '&#039;', '|', '?', '#', '%'], ['', '', '', '-', '', '', '', '', '', '', ''], strtolower($video_title));

  // escaping the string 
  $video_title_with_hyphens = mysqli_real_escape_string($connection, $video_title_with_hyphens);


  if ($videofile['error'] === 0 && $video_thumbnail['error'] === 0) {
    $watch_id_first_value = str_pad(mt_rand(0, 999999), 9, '0', STR_PAD_LEFT);
    $watch_id_second_value = str_pad(mt_rand(0, 999999), 9, '0', STR_PAD_LEFT);
    $watchid = $watch_id_first_value . "_" . $watch_id_second_value;
    $vidoeuploadDir = '../uploads/videos/';
    // $videoName = uniqid() . '_' . $videofile['name'];
    $videoName = uniqid() . ".mp4";
    $videotagetfile = $vidoeuploadDir . $videoName;

    $thumbnailuploadDir = '../uploads/images/';
    // $bannername_thumnail = uniqid() . '_' . $video_thumbnail['name'];
    $bannername_thumnail = uniqid() . ".jpg";
    $thumbnailtargetfile = $thumbnailuploadDir . $bannername_thumnail;

    if (move_uploaded_file($videofile['tmp_name'], $videotagetfile) && move_uploaded_file($video_thumbnail['tmp_name'], $thumbnailtargetfile)) {

      $status = post_video_insertdb($watchid, $videoName, $uploadby, $bannername_thumnail, $video_title, $video_description, $category, $duration, $active_status_video, $video_title_with_hyphens, $connection);
      if ($status === "data inserted succesfully") {
        return "successfully inserted";
      } else if ($status === "something went wrong please try later") {
        return "something went wrong please try later";
      } else if ($status === "something went wrong please try later .") {
        return "something went wrong please try later .";
      }
    } else {
      return "Error uploading the video.";
    }
  } else {
    return "Error: Failed";
  }
}

function isDirectoryWritable_admin_video($directory, $videodirectry)
{
  if (!is_dir($directory) || !is_writable($directory) || !is_dir($videodirectry) || !is_writable($videodirectry)) {
    return true;
  }
}


function post_video_insertdb($watchid, $videoName, $uploadby, $bannername_thumnail, $video_title, $video_description, $category, $duration, $active_status_video, $video_url, $connection)
{
  $query = "INSERT INTO `videos` (`watch_id`, `video_name`, `uploadby`, `video_thumbnail`, `video_title`,
    `video_desc`, `category`, `duration`, `video_status`, `video_url`) VALUES (?,?,?,?,?,?,?,?,?,?)";

  if ($stmt = mysqli_prepare($connection, $query)) {
    mysqli_stmt_bind_param($stmt, 'ssisssssss', $watchid, $videoName, $uploadby, $bannername_thumnail, $video_title, $video_description, $category, $duration, $active_status_video, $video_url);
    mysqli_stmt_execute($stmt);

    if (mysqli_affected_rows($connection)) {
      return 'data inserted succesfully';
    } else {
      return "something went wrong please try later";
    }
  } else {
    return "something went wrong please try later .";
  }
}
// Function to get watch_id from the URL
function Get_watch_id()
{
  if (isset($_GET['v'])) {
    $watch_id = $_GET['v'];
    return $watch_id;
  }
}

// Function to validate and retrieve watch_id
function watchid()
{
  $connection = connect();
  $watch_id = Get_watch_id();
  $Selecting_sql = "SELECT * FROM `videos` WHERE `watch_id` = '$watch_id' LIMIT 1";
  $Selecting_sql_result = mysqli_query($connection, $Selecting_sql);

  // Redirect to index if no matching record found
  if (mysqli_num_rows($Selecting_sql_result) > 0) {
    $data = mysqli_fetch_assoc($Selecting_sql_result);
    if ($data['video_status'] == 0) {
      header("location: ../../index");
    }
  } else {
    header("location: ../../index");
  }
}

// Function to retrieve video data from the database based on watch_id
function Sql_data()
{
  $connection = connect(); // Assuming you have a function named connect() for database connection
  $watch_id = Get_watch_id();
  // Prepare the SQL statement with a placeholder for watch_id
  $selecting_sql = "SELECT * FROM `videos` WHERE `watch_id` = ?";
  $stmt = mysqli_prepare($connection, $selecting_sql);

  // Bind the watch_id parameter
  mysqli_stmt_bind_param($stmt, "s", $watch_id);

  // Execute the prepared statement
  mysqli_stmt_execute($stmt);

  // Get the result
  $result = mysqli_stmt_get_result($stmt);

  return $result;
}

// Function to fetch video data
function SelectingVideoFDB()
{
  $sql_data = Sql_data();
  $video_data = mysqli_fetch_assoc($sql_data);
  return $video_data;
}

function checkingvideostatus()
{
  $sql_data = Sql_data();
  $video_data = mysqli_fetch_assoc($sql_data);
  if ($video_data['video_status'] ===  0) {
    return true;
  } else {
    return false;
  }
}

// Function to fetch video and user data from the database
function FechingVideodbdata()
{
  $connection = connect();
  $sql_data = Sql_data(); // all the data is in this function 
  $video_data = mysqli_fetch_assoc($sql_data);

  // Selecting user from the database 
  $upload_by = $video_data['uploadby'];
  $_Selecting_user_sql = "SELECT * FROM `users` WHERE `id` = $upload_by";
  $_Selecting_user_sql_result = mysqli_query($connection, $_Selecting_user_sql);
  $user_data = mysqli_fetch_assoc($_Selecting_user_sql_result);

  return $user_data;
}


// videos sujjections 
// Function to fetch related video suggestions
function FetchingRelatedvideosSujjections()
{
  // Connect to the database
  $connection = connect();

  // Get video data
  $sql_data = Sql_data();
  $video_data = mysqli_fetch_assoc($sql_data);

  // Extract the playing video ID
  $playing_video_id = $video_data['video_id'];

  // Select related videos excluding the playing video
  $Selecting_sujjections_sql = "SELECT * FROM `videos` 
    WHERE `video_status` != '0' 
    AND `video_id` <> $playing_video_id 
    ORDER BY upload_time DESC 
    LIMIT 12";

  $Selecting_sujjections_sql_result = mysqli_query($connection, $Selecting_sujjections_sql);

  // Array to store video data and related user data
  $video_data_array = [];

  // Loop through the selected suggestions
  while ($sujjections_Data = mysqli_fetch_assoc($Selecting_sujjections_sql_result)) {
    // Get user ID for the current suggestion
    $userid = $sujjections_Data['uploadby'];

    // Fetch user data based on the user ID
    $posted_by_sql = "SELECT * FROM `users` WHERE `id` = '$userid'";
    $posted_by_sql_result = mysqli_query($connection, $posted_by_sql);
    $user_data = mysqli_fetch_assoc($posted_by_sql_result);

    // Truncate video title if it's too long
    $video_title = $sujjections_Data['video_title'];
    $video_title_edit = strlen($video_title) > 60 ? substr($video_title, 0, 60) . "..." : $video_title;

    // Truncate video description if it's too long
    $videodesc = $sujjections_Data['video_desc'];
    $videodesc_edit = strlen($videodesc) > 60 ? substr($videodesc, 0, 60) . "..." : $videodesc;

    // Store video data and related user data in an array
    $video_data_array[] = [
      'videosdata' => $sujjections_Data,
      'user_data' => $user_data,
      'video_title_edit' => $video_title_edit,
      'videodesc_edit' => $videodesc_edit,
    ];
  }

  // Return the array of video data
  return $video_data_array;
}

// Function to fetch video comments
function FetchingVidoesComment()
{
  // Connect to the database
  $connection  = connect();

  // Get video data
  $Get_video_dat_sql = Sql_data();
  $video_data = mysqli_fetch_assoc($Get_video_dat_sql);

  if (isset($video_data)) {
    $video_id = $video_data['video_id'];
  }

  // Select comments for the current video
  $comments_sql = "SELECT * 
    FROM `videos_comments` 
    WHERE `parent_video_id` = $video_id
    ORDER BY `comment_time` DESC";

  $comments_sql_result = mysqli_query($connection, $comments_sql);

  // Array to store comments and related user data
  $comments_array = [];

  // Check if there are comments
  if (mysqli_num_rows($comments_sql_result) > 0) {
    // Loop through the comments
    while ($videos_comment_data = mysqli_fetch_assoc($comments_sql_result)) {
      // Get user ID for the current comment
      $userid = $videos_comment_data['comment_by'];

      // Fetch user data based on the user ID
      $comment_posted_by_sql = "SELECT * FROM `users` WHERE `id` = $userid LIMIT 1";
      $comment_posted_by_sql_result = mysqli_query($connection, $comment_posted_by_sql);
      if (mysqli_num_rows($comment_posted_by_sql_result) > 0) {

        $user_data = mysqli_fetch_assoc($comment_posted_by_sql_result);

        // Store comment data and related user data in an array
        $comments_array[] = [
          'uploadby' => $user_data,
          'comments_data' => $videos_comment_data,
          // Add more fields as needed
        ];
      } else {
        return $comments_array = [];
      }
    }
    // Return the array of comments
    return $comments_array;
  }
}





function Fetchinglikes()
{
  $html = "";

  // Check if the user is logged in
  if (isset($_SESSION['loggedin'])) {
    $userid = $_SESSION['userid'];
    $sql_data = Sql_data();
    $connection = connect();
    $video_data = mysqli_fetch_assoc($sql_data);
    $videoid = (int)$video_data['video_id'];

    // Query to get user's like and dislike data for the video
    $selecting_user_likes_table_sql = "SELECT * FROM `video_likes` WHERE `user_id` = '$userid' AND `video_id` = '$videoid' LIMIT 1";
    $selecting_user_likes_table_sql_result = mysqli_query($connection, $selecting_user_likes_table_sql);

    // Query to get total likes and dislikes for the video
    $likedislikessum_sql = "SELECT video_id, SUM(likes) AS total_likes, SUM(dislikes) AS total_dislikes 
        FROM video_likes 
        WHERE video_id = ? 
        GROUP BY video_id";
    $stmt = mysqli_prepare($connection, $likedislikessum_sql);
    mysqli_stmt_bind_param($stmt, "i", $videoid);
    mysqli_stmt_execute($stmt);
    $likedislikessum_sql_result = mysqli_stmt_get_result($stmt);
    $likesdata = mysqli_fetch_assoc($likedislikessum_sql_result);

    // Initialize likes and dislikes count
    $likes = isset($likesdata['total_likes']) ? $likesdata['total_likes'] : 0;
    $dislikes = isset($likesdata['total_dislikes']) ? $likesdata['total_dislikes'] : 0;

    if (mysqli_num_rows($selecting_user_likes_table_sql_result) == 1) {
      // User has liked or disliked the video
      $user_like_dislike_data = mysqli_fetch_assoc($selecting_user_likes_table_sql_result);

      if ($user_like_dislike_data['likes'] == 1 || $user_like_dislike_data['dislikes'] == 0) {
        // User liked the video
        $html .= '<div class="video-socials">';
        $html .= '<button id="like-button" class="active"><img src="../../assets/img/like.png" id="like-image"><span id="like-count">' . $likes . '</span></button>';
        $html .= '<button id="dislike-button"><img src="../../assets/img/dislike.png" id="dislike-image"><span id="dislike-count">' . $dislikes . '</span></button>';
        $html .= '</div>';
      } else if ($user_like_dislike_data['dislikes'] == 1 || $user_like_dislike_data['likes'] == 0) {
        // User disliked the video
        global $likesdata;
        initializeLikesData($likesdata);
        $html .= '<div class="video-socials">';
        $html .= '<button id="like-button"><img src="../../assets/img/like.png" id="like-image"><span id="like-count">' . $likes . '</span></button>';
        $html .= '<button id="dislike-button" class="active"><img src="../../assets/img/dislike.png" id="dislike-image"><span id="dislike-count">' . $dislikes . '</span></button>';
        $html .= '</div>';
      }
    } else {
      // User has not liked or disliked the video
      $html .= '<div class="video-socials">';
      $html .= '<button id="like-button"><img src="../../assets/img/like.png" id="like-image"><span id="like-count">' . $likes . '</span></button>';
      $html .= '<button id="dislike-button"><img src="../../assets/img/dislike.png" id="dislike-image"><span id="dislike-count">' . $dislikes . '</span></button>';
      $html .= '</div>';
    }
  } else {
    // User is not logged in, display default likes and dislikes
    global $likes;
    global $dislikes;
    // Usage example:
    $html .= '<div class="video-socials">';
    $html .= '<button id="like-button"><img src="../../assets/img/like.png" id="like-image"><span id="like-count">' . $likes . '</span></button>';
    $html .= '<button id="dislike-button"><img src="../../assets/img/dislike.png" id="dislike-image"><span id="dislike-count">' . $dislikes . '</span></button>';
    $html .= '</div>';
  }

  return $html;
}
function Fetchinglikes_for_no_logedin_in()
{
  $html = "";
  $sql_data = Sql_data();
  $connection = connect();
  $video_data = mysqli_fetch_assoc($sql_data);
  $videoid = (int)$video_data['video_id'];

  // Query to get total likes and dislikes for the video
  $likedislikessum_sql = "SELECT video_id, SUM(likes) AS total_likes, SUM(dislikes) AS total_dislikes 
        FROM video_likes 
        WHERE video_id = ? 
        GROUP BY video_id";
  $stmt = mysqli_prepare($connection, $likedislikessum_sql);
  mysqli_stmt_bind_param($stmt, "i", $videoid);
  mysqli_stmt_execute($stmt);
  $likedislikessum_sql_result = mysqli_stmt_get_result($stmt);
  $likesdata = mysqli_fetch_assoc($likedislikessum_sql_result);

  // Initialize likes and dislikes count
  $likes = isset($likesdata['total_likes']) ? $likesdata['total_likes'] : 0;
  $dislikes = isset($likesdata['total_dislikes']) ? $likesdata['total_dislikes'] : 0;

  $html .= '<div class="video-socials nohover">';
  $html .= '<button><img src="../../assets/img/like.png"><span id="like-count">' . $likes . '</span></button>';
  $html .= '<button><img src="../../assets/img/dislike.png"><span id="dislike-count">' . $dislikes . '</span></button>';
  $html .= '</div>';


  return $html;
}

// Function to initialize likes and dislikes data
function initializeLikesData(&$likesdata)
{
  global $likesdata;

  if (!isset($likesdata['total_likes'])) {
    $likesdata['total_likes'] = 0;
  }

  if (!isset($likesdata['total_dislikes'])) {
    $likesdata['total_dislikes'] = 0;
  }
}


// delete comment function 
// Function to delete a comment
function delete_comment($commentid)
{
  // Check if admin permissions are disabled
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }

  $connection = connect();
  $commentid = $commentid;

  // Check if comment ID is missing
  if (empty($commentid)) {
    return 'missing fields';
  }

  // Sanitize comment ID
  $commentid = senitizingdata($commentid);

  // Select the comment to be deleted
  $selecting_video_sql = "SELECT * FROM `videos_comments` WHERE `comment_id` = $commentid LIMIT 1";
  $selecting_video_sql_result = mysqli_query($connection, $selecting_video_sql);
  $videodata = mysqli_fetch_assoc($selecting_video_sql_result);

  // Check if the comment exists
  if (mysqli_num_rows($selecting_video_sql_result) > 0) {
    // Delete the comment
    $delete_video_sql = "DELETE FROM `videos_comments` WHERE `videos_comments`.`comment_id` = $commentid.";
    if (mysqli_query($connection, $delete_video_sql)) {
      return "comment deleted successfully";
    } else {
      return 'an error occurred';
    }
  } else {
    return 'no record found in the database';
  }
}


function updateactiondb($action, $videoid)
{
  $connection = connect();
  $action     = $action;
  $videoid    = $videoid;
  if (!isset($_SESSION['loggedin'])) {
    return "Please Login First";
  } else {
    $userid = $_SESSION['userid'];
  }
  if (empty($action) || empty($videoid) || empty($userid)) {
    return 'missing fields';
  }


  if ($action == 'like') {
    $selecting_user_likes_table_sql = "SELECT * FROM `video_likes` WHERE `user_id` = $userid AND `video_id` = $videoid LIMIT 1";
    $selecting_user_likes_table_sql_result = mysqli_query($connection, $selecting_user_likes_table_sql);
    if (mysqli_num_rows($selecting_user_likes_table_sql_result) == 1) {
      $user_like_dislike_data = mysqli_fetch_assoc($selecting_user_likes_table_sql_result);
      // userid 
      $likedislike_id = $user_like_dislike_data['id'];
      // conditon for checking action if user already like video
      if ($user_like_dislike_data['likes'] == 1 && $user_like_dislike_data['dislikes'] == 0) {
        $deleting_like_data_sql = "DELETE FROM `video_likes` WHERE `video_likes`.`id` = $likedislike_id";
        if ($deleting_like_data_sql_result = mysqli_query($connection, $deleting_like_data_sql)) {
          return 'delete like succesfully';
        } else {
          return 'something went wrong please try later';
        }
      } else if ($user_like_dislike_data['dislikes'] == 1 && $user_like_dislike_data['likes'] == 0) {
        $updating_like_dislike_data_sql = "UPDATE `video_likes` SET `likes` = 1 , `dislikes` = 0 WHERE `video_likes`.`id` = $likedislike_id";
        if ($updating_like_dislike_data_sql_result = mysqli_query($connection, $updating_like_dislike_data_sql)) {
          return 'like updated successfully';
        } else {
          return 'something went wrong please try later';
        }
      }
    } else {
      $inserting_like_sql = "INSERT INTO `video_likes` (`video_id`, `user_id`, `likes`, `dislikes`) VALUES ($videoid, $userid , 1, 0)";
      if ($inserting_like_sql_result = mysqli_query($connection, $inserting_like_sql)) {
        return 'liked succesfully';
      } else {
        return 'something went wrong please try later';
      }
    }
  } else if ($action === 'dislike') {
    $selecting_user_likes_table_sql = "SELECT * FROM `video_likes` WHERE `user_id` = $userid AND `video_id` = $videoid LIMIT 1";
    $selecting_user_likes_table_sql_result = mysqli_query($connection, $selecting_user_likes_table_sql);
    if (mysqli_num_rows($selecting_user_likes_table_sql_result) == 1) {
      $user_like_dislike_data = mysqli_fetch_assoc($selecting_user_likes_table_sql_result);
      // userid 
      $likedislike_id = $user_like_dislike_data['id'];
      // conditon for checking action if user already like video
      if ($user_like_dislike_data['dislikes'] == 1 && $user_like_dislike_data['likes'] == 0) {
        $deleting_like_data_sql = "DELETE FROM `video_likes` WHERE `video_likes`.`id` = $likedislike_id";
        if ($deleting_like_data_sql_result = mysqli_query($connection, $deleting_like_data_sql)) {
          return 'delete dislike succesfully';
        } else {
          return 'something went wrong please try later';
        }
      } else if ($user_like_dislike_data['likes'] == 1 && $user_like_dislike_data['dislikes'] == 0) {
        $updating_like_dislike_data_sql = "UPDATE `video_likes` SET `likes` = 0 , `dislikes` = 1 WHERE `video_likes`.`id` = $likedislike_id";
        if ($updating_like_dislike_data_sql_result = mysqli_query($connection, $updating_like_dislike_data_sql)) {
          return 'dislike updated successfully';
        } else {
          return 'something went wrong please try later';
        }
      }
    } else {
      $inserting_like_sql = "INSERT INTO `video_likes` (`video_id`, `user_id`, `likes`, `dislikes`) VALUES ($videoid, $userid , 0, 1)";
      if ($inserting_like_sql_result = mysqli_query($connection, $inserting_like_sql)) {
        return 'disliked succesfully';
      } else {
        return 'something went wrong please try later';
      }
    }
  }
}


// Function to fetch users' data for listing
function fetchingusers()
{
  // Check if the user is logged in
  if (isset($_SESSION['userid'])) {
    $activeuserid = $_SESSION['userid'];
  }

  $connection      = connect();
  $html            = "";

  // Pagination settings
  $itemsPerPage = 10;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Validate and set the current page
  if (!is_numeric($currentPage)) {
    $currentPage = 1;
  }

  $offset = ($currentPage - 1) * $itemsPerPage;

  // SQL query to fetch users' data with pagination
  $user_sql = "SELECT * FROM users
  WHERE id <> $activeuserid
  ORDER BY Registerd_time DESC
  LIMIT $offset, $itemsPerPage";
  $user_sql_result = $connection->query($user_sql);

  $usersdata = [];

  // Fetch users' data and store it in an array
  while ($users_data  = mysqli_fetch_assoc($user_sql_result)) {
    $usersdata[] = $users_data;
  }

  return $usersdata;
}
function Fetchingpages()
{
  $connection      = connect();
  // Pagination settings
  $itemsPerPage = 10;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Validate and set the current page
  if (!is_numeric($currentPage)) {
    $currentPage = 1;
  }

  $offset = ($currentPage - 1) * $itemsPerPage;

  // SQL query to fetch users' data with pagination
  $pages_sql = "SELECT * FROM `admin_pages` LIMIT $offset, $itemsPerPage";
  $pages_sql_result = $connection->query($pages_sql);

  $pagesdata = [];

  // Fetch users' data and store it in an array
  while ($pages_data  = mysqli_fetch_assoc($pages_sql_result)) {
    $pagesdata[] = $pages_data;
  }

  return $pagesdata;
}

// Function to update users' data
function updatingusersdata($POST_REQUEST)
{
  // Check if admin permissions are disabled
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }

  $connection   = connect();

  // Extract data from the POST request
  $username     = $POST_REQUEST['username'];
  $emailadress  = $POST_REQUEST['emailadress'];
  $activestatus = $POST_REQUEST['activestatus'];
  $user_id      = $POST_REQUEST['user_id'];


  // Check if required fields are missing
  if (empty($username) || empty($emailadress) || empty($user_id)) {
    return "missing fields";
  }

  // Check if the user is logged in and has admin access
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "please login first";
  }

  // SQL query to select the user to be updated
  $selecting_user_sql = "SELECT * FROM `users` WHERE `id` = $user_id LIMIT 1";
  $selecting_user_sql_result = mysqli_query($connection, $selecting_user_sql);

  // Check if the user exists
  if (mysqli_num_rows($selecting_user_sql_result) > 0) {
    // SQL query to update user data
    $updaing_data_sql = "UPDATE `users` SET `username` = '$username', `user_email` = '$emailadress', `Active` = '$activestatus' WHERE `users`.`id` = $user_id";

    // Execute the update query
    if (mysqli_query($connection, $updaing_data_sql)) {
      return "Data updated successfully";
    } else {
      return 'an error occurred';
    }
  } else {
    return 'no user found in the database';
  }
}

// Function to delete a user and associated data
function Deleting_user_function($user_id)
{
  // Check if admin permissions are disabled
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }

  $connection = connect();
  $user_id = $user_id;

  // Check for missing user_id
  if (empty($user_id)) {
    return 'missing fields';
  }
  // Define the directory for uploading images.
  $image_dir = '../uploads/images/';
  // Check if the directory is writable.
  $write_able_status_image_dir = isDirectoryWritable_cat($image_dir);
  if ($write_able_status_image_dir) {
    return "The directory is not writable or does not exist.";
  }

  // Check if user is logged in and has admin access
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "please login first";
  }

  $user_id = senitizingdata($user_id);

  // Select user from the database
  $selecting_user_sql = "SELECT * FROM `users` WHERE `id` = $user_id LIMIT 1";
  $selecting_user_sql_result = mysqli_query($connection, $selecting_user_sql);

  $userdata = mysqli_fetch_assoc($selecting_user_sql_result);
  // Check if user exists
  if (mysqli_num_rows($selecting_user_sql_result) > 0) {
    // Retrieve videos associated with the user
    $user_videos_data_sql = "SELECT * FROM `videos` WHERE `uploadby` = '$user_id'";
    $user_videos_data_sql_result = mysqli_query($connection, $user_videos_data_sql);

    // Loop through videos and delete associated files
    while ($videos_data = mysqli_fetch_assoc($user_videos_data_sql_result)) {
      $videoFilePath = '../uploads/videos/' . $videos_data['video_name'];
      if (file_exists("$videoFilePath")) {
        unlink("$videoFilePath"); // Delete video file
      }

      $imageFilePath = '../uploads/images/' . $videos_data['video_thumbnail'];
      if (file_exists("$imageFilePath")) {
        unlink("$imageFilePath"); // Delete image file
      }
    }

    if ($userdata['user_profile'] != "profile.png") {
      $profileimagepath = '../uploads/images/' . $userdata['user_profile'];
      if (file_exists("$profileimagepath")) {
        unlink("$profileimagepath"); // Delete image file
      }
    }

    $user_comments_data_sql = "SELECT * FROM `videos_comments` WHERE `comment_by` = '$user_id'";
    $user_comments_data_sql_result = mysqli_query($connection, $user_comments_data_sql);

    if (mysqli_num_rows($user_comments_data_sql_result) > 0) {
      // Delete all comments associated with the user
      $deleting_all_videos_sql = "DELETE FROM `videos_comments` WHERE `videos_comments`.`comment_by` = $user_id";
      mysqli_query($connection, $deleting_all_videos_sql);
    }

    $deleting_all_notificaiton_sql = "DELETE FROM `notifications` WHERE `notifications`.`noti_submit_by` = $user_id";
    mysqli_query($connection, $deleting_all_notificaiton_sql);

    // Delete all videos associated with the user
    $deleting_all_videos_sql = "DELETE FROM `videos` WHERE `videos`.`uploadby` = $user_id";
    mysqli_query($connection, $deleting_all_videos_sql);

    // Delete the user
    $delete_user_sql = "DELETE FROM `users` WHERE `users`.`id` = $user_id";
    if ($delete_user_sql_result = mysqli_query($connection, $delete_user_sql)) {
      return 'User deleted successfully';
    } else {
      return 'an error occurred';
    }
  } else {
    return 'no record found in the database';
  }
}

// Function to calculate pagination information
function calculatePaginationInfo()
{
  $connection = connect();
  $itemsPerPage = 10;
  $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

  // Handle the case where $currentPage is not numeric (e.g., redirect to the first page)
  if (!is_numeric($currentPage)) {
    $currentPage = 1;
  }

  // Count total number of users
  $sql = "SELECT COUNT(*) AS total FROM users";
  $result = $connection->query($sql);
  $row = $result->fetch_assoc();
  $totalPages = ceil($row['total'] / $itemsPerPage);

  $connection->close();

  return [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages
  ];
}

// Function to get data for video settings
function btndata()
{
  $connection = connect();
  $id = 1;
  $get_status_sql = "SELECT * FROM `videosettings` WHERE `id` = '$id'";
  $get_status_sql_result = mysqli_query($connection, $get_status_sql);
  $status_data = mysqli_fetch_assoc($get_status_sql_result);
  return $status_data;
}

// Function to enable or disable a feature in video settings
function disable_enable_feature($_Post_args)
{
  // Check if admin permissions are disabled
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }

  // Check if user is logged in and has admin access
  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "please login first";
  }

  $id = 1;
  $InputValue = $_Post_args;
  $connection = connect();

  // Get current status from the database
  $get_status_sql = "SELECT * FROM `videosettings` WHERE `id` = '$id'";
  $get_status_sql_result = mysqli_query($connection, $get_status_sql);
  $status_data = mysqli_fetch_assoc($get_status_sql_result);

  // Update the status based on the input value
  if ($InputValue == '0' || $status_data['disable_enable_status'] == '1') {
    $update_sql = "UPDATE `videosettings` SET `disable_enable_status` = '0' WHERE `videosettings`.`id` = 1";
    if (mysqli_query($connection, $update_sql)) {
      return "Successfully Updated";
    } else {
      return "nothing";
    }
  } else if ($InputValue == '1' || $status_data['disable_enable_status'] == '0') {
    $update_sql = "UPDATE `videosettings` SET `disable_enable_status` = '1' WHERE `videosettings`.`id` = 1";
    if (mysqli_query($connection, $update_sql)) {
      return "Successfully Updated";
    } else {
      return "nothing";
    }
  } else {
    return "something went wrong please try later";
  }
}

// Function to insert comments into the database

function insertcommentsintodatabase($_POST_REQUEST)
{
  $connection = connect();
  if (session_status() === PHP_SESSION_NONE) {
    // If session is not already started, start it.
    session_start();
    session_regenerate_id();
    // Additional session-related code can go here.
  }
  if (!isset($_SESSION['loggedin'])) {
    return "please login first";
  }
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  $userid = $_SESSION['userid'];
  $parent_video_id = $_POST_REQUEST['videoid'];
  $comment_content = $_POST_REQUEST['comment_content'];
  $uploadby = $_POST_REQUEST['uploadby'];

  $userid = senitizingdata($userid);
  $parent_video_id = senitizingdata($parent_video_id);

  if (empty($userid) || empty($parent_video_id) || empty($comment_content)) {
    return "missing fields";
  }

  $inserting_data_sql = "INSERT INTO `videos_comments` (`parent_video_id`, `comment_by`, `comment_data`) VALUES ('$parent_video_id', '$userid', '$comment_content')";
  if (mysqli_query($connection, $inserting_data_sql)) {
    $notification_sql = "INSERT INTO `notifications` (`noti_user_id`, `noti_submit_by`, `parent_video_id`, `noti_subject`, `noti_status`) 
    VALUES ('$uploadby', '$userid', '$parent_video_id', ' Commented on your video ...', '1')";
    mysqli_query($connection, $notification_sql);
    return "Data inserted succesfully";
  } else {
    return "something went wrong please try later";
  }
}


function latest_comment()
{
  $connection = connect();
  if (isset($_SESSION['loggedin'])) {
    $html = '';
    $userid = $_SESSION['userid'];
    $comment_sql = "SELECT * 
        FROM `videos_comments` 
        WHERE `comment_by` = $userid
        ORDER BY `comment_time` DESC LIMIT 1";
    $comment_sql_result = mysqli_query($connection, $comment_sql);
    if (mysqli_num_rows($comment_sql_result) > 0) {
      $comment_data = mysqli_fetch_assoc($comment_sql_result);
      $userid = $comment_data['comment_by'];
      $comment_posted_by_sql = "SELECT * FROM `users` WHERE `id` = $userid LIMIT 1";
      $comment_posted_by_sql_result = mysqli_query($connection, $comment_posted_by_sql);
      $uploadtime = $comment_data['comment_time'];
      $timeago = calculateTimeAgo($uploadtime);


      $user_data = mysqli_fetch_assoc($comment_posted_by_sql_result);

      $html .= '<div class="comments" id="commentid' . $comment_data['comment_id'] . '">';
      $html .= '<div class="profile-data">';
      $html .= '<div class="comments-image">';
      $html .= '<img src="../../uploads/images/' . $user_data['user_profile'] . '">';
      $html .= '</div>';
      $html .= '<div class="comments-text">';
      $html .= '<div class="comment-text-header">';
      $html .= '<h3>' . $user_data['username'] . '</h3>';
      $html .= '<span>' . $timeago . '</span>';
      $html .= '</div>';
      $html .= '<p>' . $comment_data['comment_data'] . '</p>';
      $html .= '</div>';
      $html .= '</div>';
      $html .= '</div>';
    }
    return $html;
  }
}

function addpagesintodb($page_name, $mini_heading, $page_url, $heading_desc, $main_text, $page_icon)
{

  // Define the directory for uploading images.
  $imagesdirectory = '../uploads/images/';

  // Check if the directory is writable.
  $write_able_status = isDirectoryWritable_cat($imagesdirectory);
  if ($write_able_status) {
    return "The directory is not writable or does not exist.";
  }
  if (empty($page_name) || empty($mini_heading) || empty($heading_desc) || empty($main_text) || empty($page_url) || empty($page_icon['name'])) {
    return "missing fields";
  }

  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return "This Action Is Disabled In Demo Mode";
  }
  $page_icon = $page_icon;

  $connection   = connect();
  $selecing_sql = "SELECT * FROM `admin_pages` WHERE `page_url` = '$page_url'";
  $selecing_sql_result = mysqli_query($connection, $selecing_sql);
  if (mysqli_num_rows($selecing_sql_result) > 0) {
    return "url already exists";
  }
  $page_name = mysqli_real_escape_string($connection, $page_name);
  $mini_heading = mysqli_real_escape_string($connection, $mini_heading);
  $heading_desc = mysqli_real_escape_string($connection, $heading_desc);
  $main_text    = mysqli_real_escape_string($connection, $main_text);

  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return "Plesse login as admin first";
  }
  $page_icon_name = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
  $icon_dir = '../uploads/images/';
  // $bannername_thumnail = uniqid() . '_' . $video_thumbnail['name'];
  $icon = $page_icon_name . ".png";
  $icon_target = $icon_dir . $icon;
  $page_status = 1;
  if (move_uploaded_file($page_icon['tmp_name'], $icon_target)) {
    $insert_sql = "INSERT INTO `admin_pages` (`page_status`, `page_name`, `page_mini_heading`, `page_heading_desc`, `page_main_text`, `page_url`, `page_img`)
     VALUES ('$page_status', '$page_name', '$mini_heading', '$heading_desc', '$main_text', '$page_url', '$icon')";
    if (mysqli_query($connection, $insert_sql)) {
      return "Data inserted successfully";
    } else {
      return "Something went wrong please try later";
    }
  } else {
    return "Something went wrong please try later_";
  }
}

function pages_data()
{
  $connction = connect();
  if (isset($_GET['page_url'])) {
    if (!empty($_GET['page_url'])) {
      $page_url = $_GET['page_url'];
      $selecting_data_sql = "SELECT * FROM `admin_pages` WHERE `page_url` = '$page_url'";
      $selecting_data_sql_result = mysqli_query($connction, $selecting_data_sql);
      $page_info = [];
      if (mysqli_num_rows($selecting_data_sql_result) > 0) {
        $page_data          = mysqli_fetch_assoc($selecting_data_sql_result);
        $page_name          = $page_data['page_name'];
        $page_mini_heading  = $page_data['page_mini_heading'];
        $page_heading_desc  = $page_data['page_heading_desc'];
        $page_main_text     = $page_data['page_main_text'];
        $page_img            = $page_data['page_img'];

        $page_info = [
          'page_name' => $page_name,
          'page_mini_heading' => $page_mini_heading,
          'page_heading_desc' => $page_heading_desc,
          'page_main_text' => $page_main_text,
          'page_img' => $page_img,
        ];
        return $page_info;
      } else {
        header("location: ../index");
        exit();
      }
    } else {
      header("location: ../index");
      exit();
    }
  } else {
    header("location: ../index");
    exit();
  }
}

function checkingcatarg()
{
  if (isset($_GET['category'])) {
    $connection = connect();
    $category = $_GET['category'];
    $cat_select_sql = "SELECT * FROM `categories` WHERE `categorie_url` = '$category'";
    $cat_select_sql_result = mysqli_query($connection, $cat_select_sql);
    if (mysqli_num_rows($cat_select_sql_result) == 0) {
      header("location: ../index");
    }
  }
}
function checkingpagearg()
{
  $connection = connect();
  if (isset($_GET['page_id'])) {
    if (!empty($_GET['page_id'])) {
      $page_url = $_GET['page_id'];
      $selecting_data_sql = "SELECT * FROM `admin_pages` WHERE `page_id` = '$page_url'";
      $selecting_data_sql_result = mysqli_query($connection, $selecting_data_sql);
      if (mysqli_num_rows($selecting_data_sql_result) == 0) {
        header("location: dashboard");
      }
    } else {
      header("location: dashboard");
    }
  } else {
    header("location: dashboard");
  }
}

function notifications()
{
  if (isset($_SESSION['loggedin'])) {
    $userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : null;
    $connection = connect();
    $selecting_noti_sql = "SELECT * FROM notifications WHERE noti_user_id = '$userid' ORDER BY upload_time DESC LIMIT 10";
    $selecting_noti_sql_result = mysqli_query($connection, $selecting_noti_sql);
    if (mysqli_num_rows($selecting_noti_sql_result) > 0) {
      $noti_data = [];
      while ($notidata = mysqli_fetch_assoc($selecting_noti_sql_result)) {
        $userid = $notidata['noti_submit_by'];
        $parent_video_id = $notidata['parent_video_id'];

        // selecting user 
        $user_sql = "SELECT * FROM `users` WHERE `id` = '$userid'  limit 1";
        $user_sql_result = mysqli_query($connection, $user_sql);
        $userdata = mysqli_fetch_assoc($user_sql_result);
        // selecting videos 

        $video_sql = "SELECT * FROM `videos` WHERE `video_id` = '$parent_video_id'";
        $video_sql_result = mysqli_query($connection, $video_sql);
        if (mysqli_num_rows($video_sql_result) > 0) {
          $videodata = mysqli_fetch_assoc($video_sql_result);
          $video_id = $videodata['watch_id'];
          $video_url = $videodata['video_url'];

          $noti_data[] = [
            'notification_data' => $notidata,
            'user_data' => $userdata,
            'video_id' => $video_id,
            'video_url' => $video_url,
          ];
        }
      }
      return $noti_data;
    }
  }
}

function num_rows_active_notifications()
{
  $userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : null;
  $connection = connect();
  $selecting_noti_sql = "SELECT * FROM `notifications` WHERE `noti_user_id` = '$userid'";
  $selecting_noti_sql_result = mysqli_query($connection, $selecting_noti_sql);
  if (mysqli_num_rows($selecting_noti_sql_result) > 0) {
    $num_rows_active_noti = "SELECT * FROM `notifications` WHERE `noti_user_id` = '$userid' AND `noti_status` = '1'";
    $num_rows_active_noti_result = mysqli_query($connection, $num_rows_active_noti);
    $active_rows = mysqli_num_rows($num_rows_active_noti_result);
    return $active_rows;
  }
}

function update_notifications_status($userid)
{
  $connection = connect();
  $userid = $userid;
  $userid = senitizingdata($userid);
  $userid = mysqli_real_escape_string($connection, $userid);
  $selecting_noti_sql = "SELECT * FROM `notifications` WHERE `noti_user_id` = '$userid'";
  $selecting_noti_sql_result = mysqli_query($connection, $selecting_noti_sql);
  if (mysqli_num_rows($selecting_noti_sql_result) > 0) {
    $update_sql = "UPDATE `notifications` SET `noti_status` = '0' WHERE `notifications`.`noti_user_id` = '$userid'";
    $update_sql_resut = mysqli_query($connection, $update_sql);
    if ($update_sql_resut) {
      return "updated successfully";
    } else {
      return "An error occured";
    }
  } else {
    return "no record found in the database";
  }
}

function checkingpagestatus()
{
  $connction = connect();
  if (isset($_GET['page_url'])) {
    if (!empty($_GET['page_url'])) {
      $page_url = $_GET['page_url'];
      $selecting_data_sql = "SELECT * FROM `admin_pages` WHERE `page_url` = '$page_url'";
      $selecting_data_sql_result = mysqli_query($connction, $selecting_data_sql);
      if (mysqli_num_rows($selecting_data_sql_result) > 0) {
        $data = mysqli_fetch_assoc($selecting_data_sql_result);
        if ($data['page_status'] == 0) {
          header("location: index");
        }
      } else {
        header("location: index");
      }
    }
  }
}



function settingsupdate($website_title, $website_url, $website_logo, $website_favicon, $setting_row_id, $site_desc)
{
  // Establish a database connection
  $connection = connect();

  // Website details
  $website_title = $website_title; // The title of the website
  $website_url = $website_url; // The URL of the website
  $website_logo = $website_logo; // The logo of the website
  $website_favicon = $website_favicon; // The favicon of the website
  $site_desc = $site_desc; // The favicon of the website

  $setting_row_id = $setting_row_id;

  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return json_encode([
      'message' => 'You are not logged in please login first',
    ]);
  }
  $imagesdirectry = '../uploads/images/';
  $write_able_status = isDirectoryWritable_profile($imagesdirectry);
  if ($write_able_status) {
    return  json_encode([
      'message' => 'The directory is not writable or does not exist.',
    ]);
  }
  // Check if the ADMIN_PERMISSION_STATUS constant is set to 0
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    // Return a JSON-encoded error message if the condition is true
    return json_encode(['message' => "This Action Is Disabled In Demo Mode!"]);
  }

  if (empty($website_title) || empty($website_url) ||  empty($setting_row_id)) {
    return  json_encode(['message' => 'All Fields Required !']);
  }
  // Check if either 'website_logo' or 'website_favicon' is being updated
  if (
    (!empty($_FILES['website_logo']['name']) && $_FILES['website_logo']['error'] == UPLOAD_ERR_OK) &&
    (!empty($_FILES['website_favicon']['name']) && $_FILES['website_favicon']['error'] == UPLOAD_ERR_OK)
  ) {
    $user_selecting_sql = "SELECT * FROM `settings` WHERE  `id` = ?";
    $user_selecting_stmt = mysqli_prepare($connection, $user_selecting_sql);

    if ($user_selecting_stmt) {
      mysqli_stmt_bind_param($user_selecting_stmt, 'i', $setting_row_id);
      mysqli_stmt_execute($user_selecting_stmt);

      $user_selecting_result = mysqli_stmt_get_result($user_selecting_stmt);

      if (mysqli_num_rows($user_selecting_result) > 0) {
        $data = mysqli_fetch_assoc($user_selecting_result);

        // Delete existing logo file if it's not the default 'logo.png'
        if ($data['website_logo'] != "logo.png") {
          $imagefilepath = '../uploads/images/' . $data['website_logo'];
          if (file_exists($imagefilepath)) {
            unlink($imagefilepath);
          }
        }
        // Delete existing website_fav_icon if it's not the default 'logo.png'
        if ($data['website_fav_icon'] != "favicon.png") {
          $imagefilepath = '../uploads/images/' . $data['website_fav_icon'];
          if (file_exists($imagefilepath)) {
            unlink($imagefilepath);
          }
        }

        // Generate random profile image names
        $profileiamgedir = '../uploads/images/';
        $profileimage1 = uniqid() . "1.jpg";
        $profileimage2 = uniqid() . "2.jpg";

        // Set target paths
        $profiletarget1 = $profileiamgedir . $profileimage1;
        $profiletarget2 = $profileiamgedir . $profileimage2;

        // Move uploaded files to target paths
        // Move uploaded files to target paths
        if (
          move_uploaded_file($_FILES['website_logo']['tmp_name'], $profiletarget1) &&
          move_uploaded_file($_FILES['website_favicon']['tmp_name'], $profiletarget2)
        ) {
          // Prepare SQL statement for updating database
          $user_updating_sql = "UPDATE `settings` SET `website_fav_icon` = ?, `website_logo` = ?,
                                `website_title` = ?, `website_url` = ?, `site_desc` = ? WHERE `settings`.`id` = ?";
          $user_updating_stmt = mysqli_prepare($connection, $user_updating_sql);

          if ($user_updating_stmt) {
            // Bind parameters to the prepared statement
            mysqli_stmt_bind_param(
              $user_updating_stmt,
              'sssssi',
              $profileimage2,
              $profileimage1,
              $website_title,
              $website_url,
              $site_desc,
              $setting_row_id
            );

            // Execute the prepared statement
            if (mysqli_stmt_execute($user_updating_stmt)) {
              return json_encode(['message' => 'Data Updated Successfully!']);
            }
          } else {
            // Return an error message if preparing the statement fails
            return json_encode(['message' => 'Something went wrong. Please try later.']);
          }
        } else {
          // Return an error message if moving uploaded files fails
          return json_encode(['message' => 'Error uploading files.']);
        }
      }
      // Handle the case when both files are empty or have errors
      return json_encode(['message' => 'Something went wrong. Please try later.']);
    } else {
      // Handle the case when both files are empty or have errors
      return json_encode(['message' => 'Something went wrong. Please try later.']);
    }
    // Handle the case when both files are empty or have errors
    return json_encode(['message' => 'Something went wrong. Please try later.']);
  } else if ((!empty($_FILES['website_logo']['name']) && $_FILES['website_logo']['error'] == UPLOAD_ERR_OK)) {
    $user_selecting_sql = "SELECT * FROM `settings` WHERE  `id` = ?";
    $user_selecting_stmt = mysqli_prepare($connection, $user_selecting_sql);

    if ($user_selecting_stmt) {
      mysqli_stmt_bind_param($user_selecting_stmt, 'i', $setting_row_id);
      mysqli_stmt_execute($user_selecting_stmt);

      $user_selecting_result = mysqli_stmt_get_result($user_selecting_stmt);

      if (mysqli_num_rows($user_selecting_result) > 0) {
        $data = mysqli_fetch_assoc($user_selecting_result);

        // Delete existing logo file if it's not the default 'logo.png'
        if ($data['website_logo'] != "logo.png") {
          $imagefilepath = '../uploads/images/' . $data['website_logo'];
          if (file_exists($imagefilepath)) {
            unlink($imagefilepath);
          }
        }

        // Generate random profile image names
        $profileiamgedir = '../uploads/images/';
        $profileimage1 = uniqid() . "1.jpg";
        // Set target paths
        $profiletarget1 = $profileiamgedir . $profileimage1;
        if (
          move_uploaded_file($_FILES['website_logo']['tmp_name'], $profiletarget1)
        ) {
          // Prepare SQL statement for updating database
          $user_updating_sql = "UPDATE `settings` SET `website_logo` = ?,
                         `website_title` = ?, `website_url` = ?, `site_desc` = ? WHERE `settings`.`id` = ?";
          $user_updating_stmt = mysqli_prepare($connection, $user_updating_sql);

          if ($user_updating_stmt) {
            // Bind parameters to the prepared statement
            mysqli_stmt_bind_param(
              $user_updating_stmt,
              'ssssi',
              $profileimage1,
              $website_title,
              $website_url,
              $site_desc,
              $setting_row_id
            );

            // Execute the prepared statement
            if (mysqli_stmt_execute($user_updating_stmt)) {
              return json_encode(['message' => 'Data Updated Successfully!']);
            }
          } else {
            // Return an error message if preparing the statement fails
            return json_encode(['message' => 'Something went wrong. Please try later.']);
          }
        } else {
          // Return an error message if moving uploaded files fails
          return json_encode(['message' => 'Error uploading files.']);
        }
      } else {
        // Handle the case when both files are empty or have errors
        return json_encode(['message' => 'Something went wrong. Please try later.']);
      }
    } else {
      // Handle the case when both files are empty or have errors
      return json_encode(['message' => 'Something went wrong. Please try later.']);
    }
  } else if ((!empty($_FILES['website_favicon']['name']) && $_FILES['website_favicon']['error'] == UPLOAD_ERR_OK)) {
    $user_selecting_sql = "SELECT * FROM `settings` WHERE  `id` = ?";
    $user_selecting_stmt = mysqli_prepare($connection, $user_selecting_sql);

    if ($user_selecting_stmt) {
      mysqli_stmt_bind_param($user_selecting_stmt, 'i', $setting_row_id);
      mysqli_stmt_execute($user_selecting_stmt);

      $user_selecting_result = mysqli_stmt_get_result($user_selecting_stmt);

      if (mysqli_num_rows($user_selecting_result) > 0) {
        $data = mysqli_fetch_assoc($user_selecting_result);

        // Delete existing logo file if it's not the default 'logo.png'
        if ($data['website_fav_icon'] != "favicon.png") {
          $imagefilepath = '../uploads/images/' . $data['website_fav_icon'];
          if (file_exists($imagefilepath)) {
            unlink($imagefilepath);
          }
        }

        // Generate random profile image names
        $profileiamgedir = '../uploads/images/';
        $profileimage1 = uniqid() . "1.jpg";
        // Set target paths
        $profiletarget1 = $profileiamgedir . $profileimage1;
        if (
          move_uploaded_file($_FILES['website_favicon']['tmp_name'], $profiletarget1)
        ) {
          // Prepare SQL statement for updating database
          $user_updating_sql = "UPDATE `settings` SET `website_fav_icon` = ?,
                         `website_title` = ?, `website_url` = ?, `site_desc` = ? WHERE `settings`.`id` = ?";
          $user_updating_stmt = mysqli_prepare($connection, $user_updating_sql);

          if ($user_updating_stmt) {
            // Bind parameters to the prepared statement
            mysqli_stmt_bind_param(
              $user_updating_stmt,
              'ssssi',
              $profileimage1,
              $website_title,
              $website_url,
              $site_desc,
              $setting_row_id
            );

            // Execute the prepared statement
            if (mysqli_stmt_execute($user_updating_stmt)) {
              return json_encode(['message' => 'Data Updated Successfully!']);
            }
          } else {
            // Return an error message if preparing the statement fails
            return json_encode(['message' => 'Something went wrong. Please try later.']);
          }
        } else {
          // Return an error message if moving uploaded files fails
          return json_encode(['message' => 'Error uploading files.']);
        }
      } else {
        // Handle the case when both files are empty or have errors
        return json_encode(['message' => 'Something went wrong. Please try later.']);
      }
    } else {
      // Handle the case when both files are empty or have errors
      return json_encode(['message' => 'Something went wrong. Please try later.']);
    }
  } else {
    // Prepare SQL statement for updating database
    $user_updating_sql = "UPDATE `settings` SET
              `website_title` = ?, `website_url` = ?, `site_desc` = ? WHERE `settings`.`id` = ?";
    $user_updating_stmt = mysqli_prepare($connection, $user_updating_sql);

    if ($user_updating_stmt) {
      // Bind parameters to the prepared statement
      mysqli_stmt_bind_param(
        $user_updating_stmt,
        'sssi',
        $website_title,
        $website_url,
        $site_desc,
        $setting_row_id
      );

      // Execute the prepared statement
      if (mysqli_stmt_execute($user_updating_stmt)) {
        return json_encode(['message' => 'Data Updated Successfully!']);
      }
    } else {
      // Return an error message if preparing the statement fails
      return json_encode(['message' => 'Something went wrong. Please try later.']);
    }
  }
  // Return an error message if preparing the statement fails
  return json_encode(['message' => 'Something went wrong. Please try later.']);
}

function settings()
{
  $connection = connect();
  $id = 1;
  $select_setting_sql = "SELECT * FROM `settings` LIMIT 1";
  $select_sql_result = mysqli_query($connection, $select_setting_sql);

  if (mysqli_num_rows($select_sql_result) > 0) {
    $data = mysqli_fetch_assoc($select_sql_result);
    return  $data;
  } else {
    header("location: ../panel/dashboard");
  }
}
function fetching_adds_data_admin()
{

  $connection = connect();

  $select_sql = "SELECT * FROM `adds_management` LIMIT 1";
  $select_sql_result = mysqli_query($connection, $select_sql);

  if (mysqli_num_rows($select_sql_result) > 0) {
    $data = mysqli_fetch_assoc($select_sql_result);
    return $data;
  }
}


function update_add_status($_POST_Args)
{
  $connection = connect();

  $top_banner_add = $_POST_Args['top_banner_ad'];
  $sidebar_add = $_POST_Args['sidebar_ad'];
  $bottom_banner_add = $_POST_Args['bottom_banner_add'];
  $col_id =  $_POST_Args['col_id'];

  if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_access'])) {
    return json_encode([
      'error' => 'error',
      'message' => 'You are not logged in please login first',
    ]);
  }
  // Check if the ADMIN_PERMISSION_STATUS constant is set to 0
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    // Return a JSON-encoded error message if the condition is true
    return json_encode(['error' => "error", "message" => "This Action Is Disabled In Demo Mode!"]);
  }

  if (empty($col_id)) {
    return json_encode(['error' => 'error', 'message' => 'something went wrong with your database!']);
  }

  $select_sql = "SELECT * FROM `adds_management` WHERE `add_id` = '$col_id' LIMIT 1";
  $select_sql_result = mysqli_query($connection, $select_sql);

  if (mysqli_num_rows($select_sql_result) > 0) {
    $update_sql = "UPDATE `adds_management` SET `top_add` = '$top_banner_add',
         `sidebar_add` = '$sidebar_add', `bottom_add` = '$bottom_banner_add' WHERE `adds_management`.`add_id` = '$col_id'";

    if (mysqli_query($connection, $update_sql)) {
      mysqli_close($connection); // Close the connection
      return json_encode(['success' => 'success', 'message' => 'Data updated successfully']);
    } else {
      mysqli_close($connection); // Close the connection
      return json_encode(['error' => 'error', 'message' => 'Sorry, something went wrong. Please try later!']);
    }
  } else {
    mysqli_close($connection); // Close the connection
    return json_encode(['error' => 'error', 'message' => 'No record found in the database']);
  }
}



// ------------embed feature

// Function to extract video ID from URL
function extractVideoId($videoUrl)
{
  $queryString = parse_url($videoUrl, PHP_URL_QUERY);
  parse_str($queryString, $params);
  return $params['v'];
}

function importYouTubeVideo($videoUrl)
{
  if (ENABLE_ADMIN_PERMISSIONS == 0) {
    return json_encode(['error' => "This Action Is Disabled In Demo Mode"]);
  }
  if (!empty(YOUR_YOUTUBE_API)) {

    if (empty($videoUrl)) {
      return json_encode(['error' => "Url Required For Embeding"]);
    }

    $apiKey = YOUR_YOUTUBE_API;
    // Extract video ID from URL
    $connection = connect();
    $videoId = extractVideoId($videoUrl);
    $uploadDir = "../uploads/images/";
    $category = 0;
    $active_status_video = 1;
    $video_source = 1;

    if (isset($_SESSION['loggedin'])) {
      $uploadby = $_SESSION['userid'];
    } else {
      return json_encode(["error" => "You Are Not Loggedin Please Login First!"]);
    }

    // Make request to YouTube Data API to get video snippet and thumbnails
    $url = "https://www.googleapis.com/youtube/v3/videos?id=$videoId&key=$apiKey&part=snippet,contentDetails,statistics,status";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    // Extract video information and thumbnail URL
    if (isset($data['items'][0])) {
      $videoInfo    = $data['items'][0]['snippet'];
      $title        = $videoInfo['title'];
      $description  = $videoInfo['description'];
      $thumbnailUrl = isset($videoInfo['thumbnails']['maxres']['url']) ? $videoInfo['thumbnails']['maxres']['url'] : $videoInfo['thumbnails']['high']['url'];

      // Check if contentDetails is available
      if (isset($data['items'][0]['contentDetails']['duration'])) {
        // Extract and format duration
        $durationString = $data['items'][0]['contentDetails']['duration'];

        $video_title_with_hyphens = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($title));


        $video_title_with_hyphens = str_replace(['- ', ' -', '| ', ' ', ':', ',', '&#039;', '|', '?', '#', '%'], ['', '', '', '-', '', '', '', '', '', '', ''], strtolower($title));

        // escaping the string 
        $video_title_with_hyphens = mysqli_real_escape_string($connection, $video_title_with_hyphens);


        $watch_id_first_value = str_pad(mt_rand(0, 999999), 9, '0', STR_PAD_LEFT);
        $watch_id_second_value = str_pad(mt_rand(0, 999999), 9, '0', STR_PAD_LEFT);
        $watchid = $watch_id_first_value . "_" . $watch_id_second_value;


        // Parse duration string
        $duration = new DateInterval($durationString);

        // Extract hours, minutes, and seconds
        $hours = $duration->h;
        $minutes = $duration->i;
        $seconds = $duration->s;

        // Format the duration
        if ($hours > 0) {
          $formattedDuration = sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
        } else {
          $formattedDuration = sprintf("%02d:%02d", $minutes, $seconds);
        }

        $formattedDuration; // Output the formatted duration
      } else {
        // Trim any extra space at the end
        $formattedDuration = "N/A";
      }

      // Download and move the thumbnail to the upload directory
      $thumbnailFileName = $uploadDir . $videoId .  uniqid() . '_thumbnail.jpg'; // Adjust file extension based on the thumbnail format
      $moving_status = file_put_contents($thumbnailFileName, file_get_contents($thumbnailUrl));
      $thumbnail_db = basename($thumbnailFileName);

      if ($moving_status) {
        $inserting_sql =
          "INSERT INTO `videos`(
        `watch_id`,
        `video_name`,
        `uploadby`,
        `video_thumbnail`,
        `video_title`,
        `video_desc`,
        `duration`,
        `category`,
        `video_status`,
        `video_source`,
        `video_url`
        )
        VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        if ($stmt = mysqli_prepare($connection, $inserting_sql)) {
          mysqli_stmt_bind_param(
            $stmt,
            'ssissssssis',
            $watchid,
            $videoId,
            $uploadby,
            $thumbnail_db,
            $title,
            $description,
            $formattedDuration,
            $category,
            $active_status_video,
            $video_source,
            $video_title_with_hyphens
          );
          mysqli_stmt_execute($stmt);

          if (mysqli_affected_rows($connection)) {
            return json_encode(['success' => "Video Embed Successfully", 'video_title' => $title, 'video_desc' => $description, "video_thumbnail" => $thumbnail_db]);
          } else {
            return json_encode(["error" => "something went wrong please try later"]);
          }
        } else {
          return json_encode(["error" => "something went wrong please try later"]);
        }
      }
    } else {
      return json_encode(["error" => "Video not found or API request failed"]);
    }
  } else {
    return json_encode(["error" => "Api Is Required For Embeding The Video!"]);
  }
}

/**
 * Escapes HTML special characters in a string but keeps quotes and angle brackets visible.
 *
 * @param string $str The string to be escaped.
 * @param bool $double_encode Whether to encode existing HTML entities.
 * @return string The escaped string with original quotes
 */
function html_escape($str, $double_encode = TRUE)
{
  // Escape HTML special characters
  $escaped_str = htmlspecialchars($str, ENT_NOQUOTES, 'UTF-8', $double_encode);

  // Convert back the escaped quotes and angle brackets to their original characters
  $escaped_str = str_replace(
    ['&quot;', '&#039;', '&amp;'],
    ['"', "", "&"],
    $escaped_str
  );

  return $escaped_str;
}
