<?php
session_start();
include('include/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if (isset($_GET['id']) && isset($_GET['completed']) && $_GET['completed'] == 'update') {
    $appointmentId = intval($_GET['id']);

    // 1. Fetch appointment info from newappointment
    $result = mysqli_query($con, "
        SELECT na.*, d.dentName, d.dentEmail, u.fullName 
        FROM newappointment na
        JOIN dentists d ON na.dentistId = d.id
        JOIN users u ON na.userId = u.id
        WHERE na.id = '$appointmentId'
    ");

    if ($row = mysqli_fetch_assoc($result)) {
        // Extract values
        $branch = $row['branch'];
        $purpose = $row['purpose'];
        $dentistId = $row['dentistId'];
        $userId = $row['userId'];
        $fees = $row['appointmentFees'];
        $date = $row['appointmentDate'];
        $time = $row['appointmentTime'];
        $method = $row['payment_method'];
        $payment = $row['payment'];
        $userstat = $row['userStatus'];
        $dentstat = $row['dentistStatus'];
        $guardianNotif = $row['guardianNotif'];
        $userNotif = $row['userNotif'];

        $dentistName = $row['dentName'];
        $dentistEmail = $row['dentEmail'];
        $patientName = $row['fullName'];

        try {
            // 2. Insert into appointment table
            $insert = mysqli_query($con, "
                INSERT INTO appointment 
                (branch, purpose, dentistId, userId, appointmentFees, appointmentDate, appointmentTime, payment_method, payment, userStatus, dentistStatus, seen_by_dentist, appointmentStatus, isRead, guardianNotif, userNotif)
                VALUES 
                ('$branch', '$purpose', '$dentistId', '$userId', '$fees', '$date', '$time', '$method', '$payment', '$userstat', '$dentstat', 0, 'confirmed', 0, '$guardianNotif', '$userNotif')
            ");

            if ($insert) {
                // 3. Delete the original request from newappointment
                mysqli_query($con, "DELETE FROM newappointment WHERE id = '$appointmentId'");

                // Initialize PHPMailer
                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'buenaventurapatrickian@gmail.com'; // Your Gmail
                    $mail->Password = 'ocbc eiex sino ohnn'; // Gmail App Password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('buenaventurapatrickian@gmail.com');
                    $mail->addAddress('buenaventurapatrickian@gmail.com');
                    $mail->isHTML(true);

                    $mail->Subject = "New Appointment Approved for $patientName";
                    $mail->Body = "
                          <p>You have a new confirmed appointment:</p>
                        <ul>
                            <li><strong>Patient:</strong> $patientName</li>
                            <li><strong>Date:</strong> $date</li>
                            <li><strong>Time:</strong> $time</li>
                            <li><strong>Purpose:</strong> $purpose</li>
                            <li><strong>Payment:</strong> ₱$fees</li>
                        </ul>
                        <p>Please prepare accordingly.</p>
                        <p><em>This is an automated message from Ignacio Dental Clinic.</em></p>
                    ";
                    $mail->SMTPDebug = 2;
                    //  Disable SSL Certificate Verification (Not Recommended for Production)
                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true
                        )
                    );
                    

                    if ($mail->send()) {
                        // Optional: Success message or redirection
                        echo "<script>alert('Appointment confirmed and email sent.');</script>";
                    } else {
                        echo "<script>alert('Email failed to send.');</script>";
                    }
                } catch (Exception $e) {
                    echo "<script>alert('Mailer Error: " . $mail->ErrorInfo . "');</script>";
                    error_log("Mailer Error: " . $mail->ErrorInfo);
                }
            } else {
                throw new Exception('Failed to insert appointment into the database.');
            }
        } catch (Exception $e) {
            // Handle error during insert or other issues
            echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
            error_log("Error: " . $e->getMessage());
        }
    } else {
        echo "<script>alert('No appointment record found.');</script>";
    }
} else {
    echo "<script>alert('Invalid request.');</script>";
}
?>
