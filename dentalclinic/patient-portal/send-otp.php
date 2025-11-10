<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Ensure this path is correct
include('include/config.php'); // Database connection if needed

if (!isset($_POST['childEmail']) || empty($_POST['childEmail'])) {
    echo "error: no email provided";
    exit;
}

$childEmail = trim($_POST['childEmail']);

// Debugging: Log email to make sure it's captured
error_log("Sending OTP to: " . $childEmail);

$otp = rand(100000, 999999); // Generate 6-digit OTP
$expiry = time() + 300; // OTP valid for 5 minutes

// Store OTP in session (or database)
session_start();
$_SESSION['otp'] = $otp;
$_SESSION['otp_expiry'] = $expiry;

// Debugging: Log OTP
error_log("Generated OTP: " . $otp);

$mail = new PHPMailer(true);

try {
    // SMTP Configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Change to your SMTP host
    $mail->SMTPAuth = true;
    $mail->Username = 'insanity.smurfx44@gmail.com'; // Your email
    $mail->Password = 'ystm dkaq nork kfrg'; // App password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Email Details
    $mail->setFrom('insanity.smurfx44@gmail.com');
    $mail->addAddress($childEmail);
    $mail->isHTML(true);
    $mail->Subject = "Your OTP Code";
    $mail->Body = "<h3>Your OTP Code: <strong>$otp</strong></h3><p>It is valid for 5 minutes.</p>";

    if ($mail->send()) {
        echo "success";
    } else {
        echo "error: mail send failed";
        error_log("Mailer Error: " . $mail->ErrorInfo);
    }
} catch (Exception $e) {
    echo "error: " . $e->getMessage();
    error_log("Exception: " . $e->getMessage());
}
?>
