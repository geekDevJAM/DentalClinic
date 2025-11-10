<?php
include('include/config.php');
session_start();

$dentId = $_SESSION['id'];
$sqlCancelled = "SELECT COUNT(*) AS cancelledCount 
                FROM cancelled
                WHERE cancelled.dentistId = '$dentId' 
                AND cancelled.dentistNotif = 1"; // Only count unseen ones
$resultCancelled = mysqli_query($con, $sqlCancelled);
$rowCancelled = mysqli_fetch_assoc($resultCancelled);
echo $rowCancelled['cancelledCount']; // Return only the number
?>
