<?php
session_start();
include('include/config.php');

header('Content-Type: application/json');

if (!isset($_SESSION['dlogin'])) {
    echo json_encode(["success" => false, "error" => "Access Denied"]);
    exit;
}

$dentEmail = $_SESSION['dlogin'];

// Get Dentist ID
$stmt = $con->prepare("SELECT id FROM dentists WHERE dentEmail = ?");
$stmt->bind_param("s", $dentEmail);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$dentId = $result['id'] ?? null;
$stmt->close();

if (!$dentId) {
    echo json_encode(["success" => false, "error" => "Dentist not found"]);
    exit;
}

$notificationType = $_POST['type'] ?? null;

if (!$notificationType) {
    echo json_encode(["success" => false, "error" => "Missing notification type"]);
    exit;
}

// Define SQL query based on the type of notification
$sql = "";
if ($notificationType === "appointment") {
    $sql = "UPDATE appointment SET isRead = 1 WHERE dentistId = ? AND appointmentDate = CURDATE() AND isRead = 0";
} elseif ($notificationType === "upcoming") {
    $sql = "UPDATE appointment SET isRead = 1 WHERE dentistId = ? AND appointmentDate > CURDATE() AND isRead = 0";
} elseif ($notificationType === "cancelled") {
    $sql = "UPDATE cancelled SET dentistNotif = 1 WHERE dentistId = ? AND dentistNotif = 0";
} else {
    echo json_encode(["success" => false, "error" => "Invalid notification type"]);
    exit;
}

// Execute the update query
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $dentId);
$success = $stmt->execute();
$stmt->close();

echo json_encode(["success" => $success]);
?>
