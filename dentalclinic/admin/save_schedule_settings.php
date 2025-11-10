<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch and sanitize input
    $day_schedule = isset($_POST['day_schedule']) ? implode(',', $_POST['day_schedule']) : '';
    $morning_schedule = isset($_POST['morning_schedule']) ? implode('-', $_POST['morning_schedule']) : '';
    $afternoon_schedule = isset($_POST['afternoon_schedule']) ? implode('-', $_POST['afternoon_schedule']) : '';

    // Check if required fields are filled
    if (empty($day_schedule) || empty($morning_schedule) || empty($afternoon_schedule)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    // Prepare and execute update queries for each meta_field
    $day_schedule_query = "UPDATE schedule_settings SET meta_value = '$day_schedule' WHERE meta_field = 'day_schedule'";
    $morning_schedule_query = "UPDATE schedule_settings SET meta_value = '$morning_schedule' WHERE meta_field = 'morning_schedule'";
    $afternoon_schedule_query = "UPDATE schedule_settings SET meta_value = '$afternoon_schedule' WHERE meta_field = 'afternoon_schedule'";

    // Execute the queries and check for errors
    $day_schedule_result = mysqli_query($con, $day_schedule_query);
    $morning_schedule_result = mysqli_query($con, $morning_schedule_query);
    $afternoon_schedule_result = mysqli_query($con, $afternoon_schedule_query);

    if ($day_schedule_result && $morning_schedule_result && $afternoon_schedule_result) {
        echo json_encode(['status' => 'success', 'message' => 'Schedule updated successfully.']);
    } else {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Error updating schedule: ' . mysqli_error($con)
        ]);
    }

    // Close the database connection
    mysqli_close($con);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>