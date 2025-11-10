<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();

try {
    // Enable MySQLi error reporting
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    if (isset($_POST['childUserID']) && isset($_POST['childEmail'])) {
        $childUserID = mysqli_real_escape_string($con, $_POST['childUserID']);
        $childEmail = mysqli_real_escape_string($con, $_POST['childEmail']);

        $query = "SELECT * FROM users WHERE id='$childUserID' AND email='$childEmail'";
        $result = mysqli_query($con, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "exists"; // Child ID and Email match
        } else {
            echo "not_found"; // No match found
        }
    }
} catch (Exception $e) {
    // Handle any database errors
    error_log("Database error: " . $e->getMessage()); // Log error for debugging
    echo "error"; // Send a generic error message to the frontend
}
?>
