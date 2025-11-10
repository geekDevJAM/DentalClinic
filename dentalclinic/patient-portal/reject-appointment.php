<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Get the appointment ID and reason from the GET request
$appointmentId = $_GET['id'];
$reason = $_GET['reason'];  // Fetch the rejection reason

// Make sure the appointment ID and reason are provided
if (!empty($appointmentId) && !empty($reason)) {
    // Fetch the appointment data from the newappointment table
    $sql = "SELECT * FROM newappointment WHERE id = '$appointmentId'";
    $result = mysqli_query($con, $sql);

    // Check if the appointment exists
    if (mysqli_num_rows($result) > 0) {
        $appointmentData = mysqli_fetch_array($result);

        // Insert the appointment data into the cancelled table with the rejection reason
        $insertCancelled = "INSERT INTO cancelled (branch, purpose, dentistId, userId, appointmentFees, appointmentDate, appointmentTime, reason)
                            VALUES ('" . $appointmentData['branch'] . "', '" . $appointmentData['purpose'] . "', '" . $appointmentData['dentistId'] . "', '" . $appointmentData['userId'] . "', 
                                    '" . $appointmentData['appointmentFees'] . "', '" . $appointmentData['appointmentDate'] . "', '" . $appointmentData['appointmentTime'] . "', 
                                    '" . mysqli_real_escape_string($con, $reason) . "')";
        $cancelledQuery = mysqli_query($con, $insertCancelled);

        // If the insertion is successful, delete the appointment from the newappointment table
        if ($cancelledQuery) {
            $deleteQuery = "DELETE FROM newappointment WHERE id = '$appointmentId'";
            mysqli_query($con, $deleteQuery);
            echo "Appointment rejected and moved to cancelled table.";
        } else {
            echo "Failed to move appointment to cancelled table.";
        }
    } else {
        echo "Appointment not found.";
    }
} else {
    echo "Invalid appointment ID or missing rejection reason.";
}
?>