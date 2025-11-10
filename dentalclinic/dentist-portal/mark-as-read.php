<?php
session_start();
include('include/config.php');

if (!isset($_SESSION['dlogin'])) {
    die(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
}

// Get appointment ID and type
$appointmentId = $_POST['appointmentId'] ?? null;
$type = $_POST['type'] ?? null;

if (!$appointmentId || !$type || !in_array($type, ['cancelled', 'appointment'])) {
    die(json_encode(['status' => 'error', 'message' => 'Invalid request']));
}

// Update the notification as read
if ($type === 'cancelled') {
    $stmt = $con->prepare("UPDATE cancelled SET dentistNotif = 0 WHERE id = ?");
} else {
    $stmt = $con->prepare("UPDATE appointment SET dentistNotif = 0 WHERE id = ?");
}

$stmt->bind_param("i", $appointmentId);
$success = $stmt->execute();
$stmt->close();

if ($success) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database update failed']);
}
?>
