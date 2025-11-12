<?php
require_once __DIR__ . '/../init.php';

function VideosViewsCount()
{
    // Connect to the database
    $connection = connect();
    if (!$connection) {
        return 'Failed to connect to the database';
    }

    // Get video data
    $sql_data = Sql_data();
    $video_data = mysqli_fetch_assoc($sql_data);
    if (!$video_data || !isset($video_data['video_id'])) {
        return 'Invalid video data';
    }

    $video_id = $video_data['video_id'];

    // Get user's IP address
    $user_ip = getUserIpAddress();
    if (!$user_ip) {
        return 'Failed to retrieve user IP address';
    }

    // Check if user's IP has viewed the video in the last 24 hours
    $has_viewed = hasUserViewedWithin24Hours($connection, $video_id, $user_ip);
    if ($has_viewed) {
        return 'You have already viewed this video in the last 24 hours';
    }

    // Log the view and update the view count
    if (!logAndViewCount($connection, $video_id, $user_ip)) {
        return 'Error updating record';
    }

    return 'View count updated';
}

function getUserIpAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
        return $_SERVER['REMOTE_ADDR'];
    }
    return false;
}

function hasUserViewedWithin24Hours($connection, $video_id, $user_ip) {
    $check_sql = "SELECT 1 FROM views_log WHERE video_id = ? AND user_ip = ? AND view_time > DATE_SUB(NOW(), INTERVAL 1 DAY) LIMIT 1";
    $check_stmt = $connection->prepare($check_sql);
    $check_stmt->bind_param("is", $video_id, $user_ip);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    return $check_result->num_rows > 0;
}

function logAndViewCount($connection, $video_id, $user_ip) {
    // Log the user's view activity
    $log_sql = "INSERT INTO views_log (video_id, user_ip) VALUES (?, ?)";
    $log_stmt = $connection->prepare($log_sql);
    $log_stmt->bind_param("is", $video_id, $user_ip);
    if (!$log_stmt->execute()) {
        return false;
    }

    // Update the view count
    $update_sql = "UPDATE videos SET views = views + 1 WHERE video_id = ?";
    $update_stmt = $connection->prepare($update_sql);
    $update_stmt->bind_param("i", $video_id);
    if (!$update_stmt->execute()) {
        return false;
    }

    return true;
}
