<?php
include('include/config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['appointmentId'])) {
    $appointmentId = intval($_POST['appointmentId']); // Sanitize input

    // Debugging: Check if the appointment ID is received
    if (!$appointmentId) {
        echo "Error: Invalid appointment ID";
        exit;
    }

    // Update dentistNotif to 0
    $query = "UPDATE cancelled SET dentistNotif = 0 WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $appointmentId);

    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
