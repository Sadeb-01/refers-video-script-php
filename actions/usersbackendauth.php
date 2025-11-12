<?php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location: ../users");
} else {
    if (isset($_POST['additionalParam'])) {
        require_once '../includes/init.php';

        // updating user data 
        $updating_status = updatingusersdata($_POST);

        $connection = connect();
        if ($updating_status == 'missing fields') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'all fields required',
            ]);
        } else if ($updating_status == 'an error occured') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'Something went wrong please try later',
            ]);
        } else if ($updating_status == 'no user found in the database') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'no record found in the database',
            ]);
        } else if ($updating_status == 'This Action Is Disabled In Demo Mode') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'This Action Is Disabled In Demo Mode',
            ]);
        } else if ($updating_status == 'please login first') {
            echo json_encode([
                'error'     => 'error',
                'message'   => 'You are not logged in pleae login first',
            ]);
        } else if ($updating_status == 'Data updated successfully') {
            $user_id = $_POST['user_id'];
            $html = "";
            $selecting_user_sql = "SELECT * FROM `users` WHERE `id` = $user_id LIMIT 1";
            $selecting_user_sql_result = mysqli_query($connection, $selecting_user_sql);
            $users_data = mysqli_fetch_assoc($selecting_user_sql_result);
            if ($users_data['Active'] == 0) {
                $user_status = 'Blocked';
                $Designedbtn = '<span class="btn btn-danger py-0 px-1 font-weight-bold">' . $user_status . '</span>';
            } else if ($users_data['Active'] == 1) {
                $user_status = "Active";
                $Designedbtn = '<span class="btn btn-success py-0 px-1 font-weight-bold">' . $user_status . '</span>';
            }

            $html            .= '<tr class="odd" id="userid' . $users_data['id'] . '">';
            $html            .= '<td class="sorting_1">' . $users_data['id'] . '</td>';
            $html            .= '<td>' . $users_data['username'] . '</td>';
            $html            .= '<td>' . $users_data['user_email'] . '</td>';
            $html            .= '<td>';
            $html            .= '' . $Designedbtn . '';
            $html            .= '</td>';
            $html            .= '<td>' . $users_data['Registerd_time'] . '</td>';
            $html            .= '<td>';
            $html            .= '<div class="d-flex align-items-center">';
            $html            .= '<button class="btn btn-primary btn-icon-split btn-circle btn-sm align-items-center" data-toggle="modal" data-target="#Modalid' . $users_data['id'] . '">';
            $html            .= '<i class="fa-solid fa-pen-to-square"></i>';
            $html            .= '</button> <button class="mx-2 btn btn-danger btn-icon-split btn-circle btn-sm align-items-center"  data-toggle="modal" data-target="#DeleteModalid' . $users_data['id'] . '">';
            $html            .= '<i class="fa-solid fa-trash"></i>';
            $html            .= '</button>';
            $html            .= '</div>';
            $html            .= '</td>';
            $html            .= '</tr>';

            echo json_encode([
                'success'     => 'success',
                'message'   => 'data inserted succesfully',
                'data'  => $html,
            ]);
        }
    } else {
        header("location: ../index");
    }
}
