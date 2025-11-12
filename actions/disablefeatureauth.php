<?php
require_once '../includes/init.php';
if (isset($_POST)) {
    if (isset($_POST['additionalParam'])) {
        $status = disable_enable_feature($_POST);
        if ($status == 'Successfully Updated') {
            $html = "";
            $connection = connect();
            $id = 1;
            $get_status_sql = "SELECT * FROM `videosettings` WHERE `id` = '$id'";
            $get_status_sql_result = mysqli_query($connection, $get_status_sql);

            $status_data = mysqli_fetch_assoc($get_status_sql_result);

            if ($status_data['disable_enable_status'] == 0) {
                $html .= '<div class="col justify-content-end d-flex">';
                $html .= '<button type="submit" class="btn btn-danger w-100 py-2 font-weight-bold" name="enable_disable_btn" value="1">';
                $html .= '<i class="fa fa-gear"></i> Enable</button>';
                $html .= '</div>';
            } else if ($status_data['disable_enable_status'] == 1) {
                $html .= '<div class="col justify-content-end d-flex">';
                $html .= '<button type="submit" class="btn btn-danger w-100 py-2 font-weight-bold" name="enable_disable_btn" value="0">';
                $html .= '<i class="fa fa-gear"></i> Disable</button>';
                $html .= '</div>';
            }

            echo json_encode([
                'success' => 'success',
                'message' => 'Successfully Updated',
                'status_data' => $html,

            ]);
        }
        if ($status === 'nothing') {
            echo json_encode([
                'error' => 'error',
                'message' => 'nothing',
            ]);
        }
        if ($status === 'something went wrong please try later') {
            echo json_encode([
                'error' => 'error',
                'message' => 'something went wrong please try later',
            ]);
        }
        if ($status === 'please login first') {
            echo json_encode([
                'error' => 'error',
                'message' => 'You are not logged in please login first',
            ]);
        }
        if ($status === 'This Action Is Disabled In Demo Mode') {
            echo json_encode([
                'error' => 'error',
                'message' => 'This Action Is Disabled In Demo Mode',
            ]);
        }
    }
    else{
        header("location: index");
    }
} else {
    header("location: ../index");
}
