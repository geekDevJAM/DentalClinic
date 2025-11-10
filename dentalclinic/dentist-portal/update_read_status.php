<?php
include('include/config.php');

if (isset($_POST['appointmentId'])) {
    $appointmentId = $_POST['appointmentId'];
    $query = "UPDATE appointment SET isRead = 1 WHERE id = '$appointmentId'";
    if (mysqli_query($con, $query)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
