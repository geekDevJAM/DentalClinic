<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Handle Date Filter
$dateFilter = "";
if (isset($_POST['filter_date'])) {
    $dateFilter = $_POST['filter_date'];
}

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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['appointmentId'])) {
    $appointmentId = intval($_POST['appointmentId']); // Sanitize input

    // Update adminNotif to 0
    $query = "UPDATE completed SET adminNotif = 0 WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $appointmentId);
    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error";
    }
    $stmt->close();
    exit; // Stop further execution to return response
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Appointment List</title>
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
                                <h1 class="mainTitle">Admin | Upcoming Appointment List</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>Upcoming Appointment List</span></li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <!-- Filter Form -->
                                <form method="POST" action="">
                                    <label for="filter_date">Select Date to Filter:</label>
                                    <input type="date" name="filter_date" id="filter_date" value="<?php echo $dateFilter; ?>">
                                    <button type="submit">Filter</button>
                                </form>

                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?>
                                <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>
                                <table class="table table-hover" id="sample-table-1">
                                    <thead>
                                        <tr>
                                            <th class="center">#</th>
                                            <th class="hidden-xs">Patient Name</th>
                                            <th> Purpose</th>
                                            <th> Fee</th>
                                            <th> Time</th>
                                            <th> Date</th>
                                            <th> Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "
                                            SELECT users.fullname AS fname, appointment.*
                                            FROM appointment
                                            JOIN users ON users.id = appointment.userId
                                            WHERE appointmentDate > CURDATE()
                                        ";

                                        // Apply Date Filter if selected
                                        if (!empty($dateFilter)) {
                                            $query .=" AND appointmentDate = '$dateFilter'";
                                        }

                                        $sql = mysqli_query($con, $query);

                                        $cnt = 1;
                                        while ($row = mysqli_fetch_array($sql)) {
                                            $rowClass = ($row['adminNotif'] == 1) ? 'unread' : '';
                                        ?>
                                            <tr class="<?php echo $rowClass; ?>" onclick="markAsRead(<?php echo $row['id']; ?>, this)">
                                                <td class="center"><?php echo $cnt; ?>.</td>
                                                <td class="hidden-xs"><?php echo $row['fname']; ?></td>
                                                <td><?php echo $row['purpose']; ?></td>
                                                <td><?php echo $row['appointmentFees']; ?></td>
                                                <td><?php echo $row['appointmentTime']; ?></td>
                                                <td><?php echo $row['appointmentDate']; ?></td>
                                                <td>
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
                                                <td>
                                                    <div class="visible-md visible-lg hidden-sm hidden-xs">
                                                    <?php 
                                                    if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) { 
                                                    ?>
                                                        <a href="view-patient.php?viewid=<?php echo $row['userId']; ?>"><i class="fa fa-eye"></i></a> ||
                                                        <a href="#" class="btn btn-transparent btn-xs tooltips" data-toggle="modal" data-target="#cancelModal" title="Cancel Appointment"><i class="fa fa-ban"></i></a>
                                                        <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                                        <h4 class="modal-title" id="cancelModalLabel">Cancel Appointment</h4>
                                                                    </div>
                                                                    <form method="POST" action="cancelled-appointment.php">
                                                                        <div class="modal-body">
                                                                            <label for="cancelReason">Please enter a reason for cancellation:</label>
                                                                            <textarea name="cancelReason" id="cancelReason" rows="4" class="form-control" required></textarea>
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
                                            $cnt = $cnt + 1;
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
    function markAsRead(appointmentId, row) {
        // Send AJAX request to update adminNotif = 0
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "", true); // Sends request to the same PHP script
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                if (xhr.responseText.trim() === "Success") {
                    row.classList.remove("unread"); // Remove bold effect
                }
            }
        };
        xhr.send("appointmentId=" + appointmentId);
    }
    </script>

    <style>
    /* Apply bold style for unread (adminNotif = 1) rows */
    .unread {
        font-weight: bold;
    }
    </style>
</body>
</html>