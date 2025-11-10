<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Check if the required parameters are set
if (isset($_GET['completed']) && $_GET['completed'] == 'update' && isset($_GET['id'])) {
    $appointmentId = $_GET['id'];

    // Fetch the appointment details
    $result = mysqli_query($con, "SELECT * FROM newappointment WHERE id = '$appointmentId'");

    if (mysqli_num_rows($result) > 0) {
        $appointment = mysqli_fetch_row($result);

        // Extract details from the appointment
        $branch = $appointment[1];
        $purpose = $appointment[2];
        $dentistId = $appointment[3];
        $userId = $appointment[4];
        $fees = $appointment[5];
        $date = $appointment[6];
        $time = $appointment[7];
        $method = $appointment[8];
        $payment = $appointment[9];
        $userstat = $appointment[11];
        $dentstat = $appointment[12];

        // Insert the completed record into the appointment table
        $insertQuery = "INSERT INTO appointment (branch, purpose, dentistId, userId, appointmentFees, appointmentDate, appointmentTime, payment_method, payment, userStatus, dentistStatus)
                        VALUES ('$branch', '$purpose', '$dentistId', '$userId', '$fees', '$date', '$time', '$method', '$payment', '$userstat', '$dentstat')";
        mysqli_query($con, $insertQuery);

        // Delete the appointment from the newappointment table
        mysqli_query($con, "DELETE FROM newappointment WHERE id = '$appointmentId'");

        $_SESSION['msg'] = "The appointment has been approved!";
    } else {
        $_SESSION['msg'] = "Appointment not found!";
    }

    // Redirect back to the appointment list page
    header("Location: appointment-list.php");
    exit();
}
?>
