<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['otp'])) {
    $enteredOtp = $_POST['otp'];
    
    if (isset($_SESSION['otp']) && time() < $_SESSION['otp_expiry']) {
        if ($enteredOtp == $_SESSION['otp']) {
            echo 'success';
            unset($_SESSION['otp']); // Clear OTP after successful verification
        } else {
            echo 'invalid';
        }
    } else {
        echo 'expired';
        unset($_SESSION['otp']);
    }
}
?>
