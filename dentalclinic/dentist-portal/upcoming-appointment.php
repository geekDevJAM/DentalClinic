<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$dateFilter = "";
$dateQuery = "";
if (isset($_POST['filter_date']) && !empty($_POST['filter_date'])) {
    $dateFilter = $_POST['filter_date'];
    $dateQuery = "AND appointment.appointmentDate = '$dateFilter'";
}

if (isset($_POST['submitCancel'])) {
    $appointmentId = $_POST['appointmentId'];
    $cancelReason = $_POST['cancelReason'];

    $result = mysqli_query($con, "SELECT * FROM appointment WHERE id = '$appointmentId'");

    if (mysqli_num_rows($result) > 0) {
        $appointment = mysqli_fetch_row($result);
        $branch = $appointment[1];
        $purpose = $appointment[2];
        $dentistId = $appointment[3];
        $userId = $appointment[4];
        $fees = $appointment[5];
        $date = $appointment[6];
        $time = $appointment[7];

        // Move to cancelled table
        $insertQuery = "INSERT INTO cancelled (branch, purpose, dentistId, userId, appointmentFees, appointmentDate, appointmentTime, reason)
                        VALUES ('$branch', '$purpose', '$dentistId', '$userId', '$fees', '$date', '$time', '$cancelReason')";
        mysqli_query($con, $insertQuery);

        // Delete from appointment table
        mysqli_query($con, "DELETE FROM appointment WHERE id = '$appointmentId'");

        $_SESSION['msg'] = "The appointment has been canceled and archived!";
    } else {
        $_SESSION['msg'] = "Appointment not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dentist | Upcoming</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .new-row {
            background-color: lightblue !important;
            transition: background-color 0.3s ease;
        }
    </style>
</head>
<body>
    <div id="app">
        <?php include('include/sidebar.php'); ?>
        <div class="app-content">
            <?php include('include/header.php'); ?>
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <section id="page-title">
                        <h1 class="mainTitle">Dentist | Upcoming Appointments</h1>
                    </section>

                    <div class="container-fluid bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); $_SESSION['msg'] = ""; ?></p>

                                <form method="POST" action="">
                                    <label for="filter_date">Select Date to Filter:</label>
                                    <input type="date" name="filter_date" id="filter_date" value="<?php echo $dateFilter; ?>">
                                    <button type="submit">Filter</button>
                                </form>

                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="center">#</th>
                                            <th>Patient Name</th>
                                            <th>Purpose</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Fee</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = mysqli_query($con, "
                                        SELECT users.fullName AS fname, appointment.* 
                                        FROM appointment 
                                        JOIN users ON users.id = appointment.userId 
                                        WHERE appointment.dentistId='" . $_SESSION['id'] . "' 
                                        AND appointment.appointmentDate > CURDATE() 
                                        $dateQuery
                                        ORDER BY STR_TO_DATE(appointment.appointmentDate, '%Y-%m-%d') DESC, 
                                                 STR_TO_DATE(appointment.appointmentTime, '%h:%i %p') ASC");

                                        $cnt = 1;
                                        while ($row = mysqli_fetch_array($sql)) {
                                            $rowClass = ($row['isRead'] == 0) ? "new-row unread" : "";
                                        ?>
                                            <tr id="row-<?php echo $row['id']; ?>" class="<?php echo $rowClass; ?>">
                                                <td class="center"><?php echo $cnt; ?>.</td>
                                                <td><?php echo $row['fname']; ?></td>
                                                <td><?php echo $row['purpose']; ?></td>
                                                <td><?php echo $row['appointmentDate']; ?></td>
                                                <td><?php echo $row['appointmentTime']; ?></td>
                                                <td><?php echo $row['appointmentFees']; ?></td>
                                                <td><?php echo ($row['userStatus'] == 1 && $row['dentistStatus'] == 1) ? "Active" : "Canceled"; ?></td>
                                                <td>
                                                    <a href="view-patient.php?viewid=<?php echo $row['ID'];?>">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                            $cnt++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include('include/footer.php'); ?>
    </div>
    <!-- start: MAIN JAVASCRIPTS -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <!-- end: MAIN JAVASCRIPTS -->
    <!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
    <script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
    <script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
    <script src="vendor/autosize/autosize.min.js"></script>
    <script src="vendor/selectFx/classie.js"></script>
    <script src="vendor/selectFx/selectFx.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
    <!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
    <!-- start: CLIP-TWO JAVASCRIPTS -->
    <script src="assets/js/main.js"></script>
    <!-- start: JavaScript Event Handlers for this page -->
    <script src="assets/js/form-elements.js"></script>
    <script>
        jQuery(document).ready(function () {
            Main.init();
            FormElements.init();
        });
    </script>
   
   <script>
  $(document).ready(function () {
    $(".view-appointment, .cancel-appointment").click(function (e) {
        e.preventDefault(); // Prevent immediate navigation
        
        let appointmentId = $(this).data("id");
        let row = $("#row-" + appointmentId);
        let url = $(this).attr("href"); // Store the URL for redirection

        $.ajax({
            url: "update_read_status.php",
            type: "POST",
            data: { appointmentId: appointmentId },
            success: function (response) {
                if (response.trim() === "success") {
                    row.removeClass("unread"); // Remove bold effect
                    row.css("font-weight", "normal");
                    
                    // Short delay before redirecting
                    setTimeout(() => { 
                        if (url !== "#") {
                            window.location.href = url;
                        }
                    }, 300);
                } else {
                    if (url !== "#") {
                        window.location.href = url; // Still navigate if AJAX fails
                    }
                }
            },
            error: function () {
                if (url !== "#") {
                    window.location.href = url; // Fallback if AJAX fails
                }
            }
        });
    });
});
    </script>
    <script>
        $(document).ready(function () {
            $(".new-row").hover(function () {
                let row = $(this);
                let appointmentId = row.attr("id").split("-")[1];

                $.ajax({
                    url: "update_read_status.php",
                    type: "POST",
                    data: { appointmentId: appointmentId },
                    success: function (response) {
                        if (response.trim() === "success") {
                            row.removeClass("new-row"); // Remove highlight permanently
                        }
                    }
                });
            });
        });
    </script>
    <!-- <script src="assets/js/notification.js"></script> -->
    <!-- end: JavaScript Event Handlers for this page -->
    <!-- end: CLIP-TWO JAVASCRIPTS -->
</body>
</html>