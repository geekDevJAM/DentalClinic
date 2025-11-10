<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

if (isset($_POST['submitCancel'])) {
    // Fetch appointmentId and cancelReason from the form submission
    $appointmentId = $_POST['appointmentId'];
    $cancelReason = $_POST['cancelReason'];

    // Fetch the appointment details
    $result = mysqli_query($con, "SELECT * FROM appointment WHERE id = '$appointmentId'");
    
    // If the appointment exists, proceed with the cancellation
    if (mysqli_num_rows($result) > 0) {
        $appointment = mysqli_fetch_row($result);

        // Extract details from the appointment
        $branch = $appointment[1];
        $purpose = $appointment[2];
        $dentistId = $appointment[3];
        $userId = $appointment[4];
        $fees = $appointment[5];
        $date = $appointment[6];
        $time = $appointment[7];

        // Insert the cancellation record into the cancelled table
        $insertQuery = "INSERT INTO cancelled (branch, purpose, dentistId, userId, appointmentFees, appointmentDate, appointmentTime, reason)
                        VALUES ('$branch', '$purpose', '$dentistId', '$userId', '$fees', '$date', '$time', '$cancelReason')";
        mysqli_query($con, $insertQuery);

        // Delete the appointment from the appointment table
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
    <title>Dentist | Today</title>
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="icon" type="image/x-icon" href="ignacio dental logo.jpg">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
</head>
<body>
    <div id="app">
        <?php include('include/sidebar.php'); ?>
        <div class="app-content">
            <?php include('include/header.php'); ?>
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <!-- start: PAGE TITLE -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Dentist | Today's Appointments</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Dentist</span></li>
                                <li class="active"><span>Appointment List</span></li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?>
                                <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>
                                <table class="table table-hover" id="sample-table-1">
                                    <thead>
                                        <tr>
                                        <th class="text-center">#</th>
                                        <th class="hidden-xs text-center">Patient Name</th>
                                        <th class="text-center">Purpose</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Time</th>
                                        <th class="text-center">Fee</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
    <?php
    $sql = mysqli_query($con, "
    SELECT 
        users.fullName AS fname, appointment.* 
    FROM 
        appointment 
    JOIN 
        users ON users.id = appointment.userId 
    WHERE appointment.dentistId='" . $_SESSION['id'] . "'
    AND appointment.appointmentDate = CURDATE()
    ");
    $cnt = 1;
    while ($row = mysqli_fetch_array($sql)) {
        // Apply bold style if isRead == 0 (unread)
        $rowStyle = ($row['isRead'] == 0) ? "font-weight: bold;" : "";
    ?>
        <tr class="<?php echo $rowClass; ?>" data-id="<?php echo $row['id']; ?>" onclick="markAsRead(<?php echo $row['id']; ?>, this)">

            <td class="center"><?php echo $cnt; ?>.</td>
            <td class="hidden-xs text-center"><?php echo htmlentities($row['fname']); ?></td>
            <td class="text-center"><?php echo htmlentities($row['purpose']); ?></td>
            <td class="text-center"><?php echo htmlentities($row['appointmentDate']); ?></td>
            <td class="text-center"><?php echo htmlentities($row['appointmentTime']); ?></td>
            <td class="text-center"><?php echo htmlentities($row['appointmentFees']); ?></td>
            <td class="text-center">
                <?php
                if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) {
                    echo "Active";
                }
                if (($row['userStatus'] == 0) && ($row['dentistStatus'] == 1)) {
                    echo "Cancel by Patient";
                }
                if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 0)) {
                    echo "Cancel by You";
                }
                ?>
            </td>
            <td class="text-center">
                <div class="visible-md visible-lg hidden-sm hidden-xs">
                    <?php 
                    if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) { 
                    ?>
                         <a href="view-patient.php?viewid=<?php echo $row['userId']; ?>" 
   class="view-appointment" 
   data-id="<?php echo $row['id']; ?>">
   <i class="fa fa-eye"></i>
</a>
||
<a href="#" class="cancel-appointment btn btn-transparent btn-xs tooltips" data-id="<?php echo $row['id']; ?>" data-toggle="modal" data-target="#cancelModal-<?php echo $row['id']; ?>">
    <i class="fa fa-ban"></i>
</a>

<!-- Modal for Cancelling Appointment -->
<div class="modal fade" id="cancelModal-<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Cancel Appointment</h4>
            </div>
            <form id="cancelForm-<?php echo $row['id']; ?>" method="POST" action="appointment-list.php">
                <div class="modal-body">
                    <label for="cancelReason">Reason for Cancellation:</label>
                    <textarea name="cancelReason" class="form-control cancel-reason" required></textarea>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="appointmentId" value="<?php echo $row['id']; ?>" />
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" name="submitCancel" class="btn btn-danger">Cancel Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

                    <?php 
                    } else {
                        echo "Canceled";
                    } 
                    ?>
                </div>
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
        <!-- start: FOOTER -->
        <?php include('include/footer.php'); ?>
    </div>

    <!-- start: MAIN JAVASCRIPTS -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <!-- start: CLIP-TWO JAVASCRIPTS -->
    <script src="assets/js/main.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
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
    <!-- start: JavaScript Event Handlers for this page -->
    <script src="assets/js/form-elements.js"></script>
    
    <script>
        jQuery(document).ready(function () {
            Main.init();
            FormElements.init();
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>$(document).ready(function () {
    $(".view-appointment").click(function (e) {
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
                    setTimeout(() => window.location.href = url, 300);
                } else {
                    window.location.href = url; // If error, still redirect
                }
            },
            error: function () {
                window.location.href = url; // If AJAX fails, still redirect
            }
        });
    });
});
</script>

<script src="assets/js/notifications.js"></script>
    <!-- end: JavaScript Event Handlers for this page -->
    <!-- end: CLIP-TWO JAVASCRIPTS -->
</body>
</html>