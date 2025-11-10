<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();


$dentistId = $_SESSION['dentist_id']; 
$dentEmail = $_POST['dentEmail'];
$gmailAppPassword = $_POST['gmailAppPassword'];

// Update dentist's Gmail and App Password
$sql = "UPDATE dentists SET dentEmail = ?, gmailAppPassword = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $dentEmail, $gmailAppPassword, $dentistId);

if ($stmt->execute()) {
    echo "Email settings updated successfully.";
} else {
    echo "Error: " . $stmt->error;
}
?>
