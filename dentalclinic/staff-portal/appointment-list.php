<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

if (isset($_GET['completed']) && $_GET['completed'] == 'update' && isset($_GET['id'])) {
    // Get the appointment ID from the URL
    $appointmentId = $_GET['id'];

    // Fetch the appointment details
    $result = mysqli_query($con, "SELECT * FROM appointment WHERE id = '$appointmentId'");

    // If the appointment exists, proceed with the completion process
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
        $method = $appointment[8];
        $payment = $appointment[9];

        // Insert the completed record into the completed table
        $insertQuery = "INSERT INTO completed (branch, purpose, dentistId, userId, appointmentFees, appointmentDate, appointmentTime, payment_method, payment)
                        VALUES ('$branch', '$purpose', '$dentistId', '$userId', '$fees', '$date', '$time', '$method', '$payment')";
        mysqli_query($con, $insertQuery);

        // Delete the appointment from the appointment table
        mysqli_query($con, "DELETE FROM appointment WHERE id = '$appointmentId'");

        $_SESSION['msg'] = "The appointment has been marked as completed and archived!";
    } else {
        $_SESSION['msg'] = "Appointment not found!";
    }

    // Redirect back to the appointment history page
    header("Location: appointment-list.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Staff | Appointment List</title>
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
            <!-- end: TOP NAVBAR -->
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <!-- start: PAGE TITLE -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Staff | Appointment List</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li>
                                    <span>Staff</span>
                                </li>
                                <li class="active">
                                    <span>Appointment List</span>
                                </li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->
                    <!-- start: BASIC EXAMPLE -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?>
                                    <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>
                                <table class="table table-hover" id="sample-table-1">
                                    <thead>
                                        <tr>
                                            <th class="center">#</th>
                                            <th class="hidden-xs">Dentist Name </th>
                                            <th>Patient Name </th>
                                            <th>Purpose </th>
                                            <th>Appointment Time </th>
                                            <th>Appointment Date </th>
                                            <th>Current Status </th>
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $secretaryId = $_SESSION['dlogin']; 
                                            $sql = mysqli_query($con, "
                                                SELECT 
                                                    dentists.dentName AS dentname, 
                                                    users.fullName AS pname, 
                                                    appointment.* 
                                                FROM 
                                                    appointment
                                                JOIN 
                                                    dentists ON dentists.id = appointment.dentistId
                                                JOIN 
                                                    users ON users.id = appointment.userId
                                                JOIN 
                                                    staffs ON staffs.staffEmail = '$secretaryId' 
                                                WHERE 
                                                    appointment.branch = staffs.branchDeployment
                                                AND
                                                    appointment.appointmentDate = CURDATE()
                                            ");
                                            $cnt = 1;
                                            while ($row = mysqli_fetch_array($sql)) {
                                            ?>
                                            <tr>
                                                <td class="center"><?php echo $cnt; ?>.</td>
                                                <td class="hidden-xs"><?php echo $row['dentname']; ?></td>
                                                <td class="hidden-xs"><?php echo $row['pname']; ?></td>
                                                <td><?php echo $row['purpose']; ?></td>
                                                <td><?php echo $row['appointmentTime']; ?></td>
                                                <td><?php echo $row['appointmentDate']; ?></td>
                                                <td>
                                                    <?php if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) {
                                                        echo "Active";
                                                    }
                                                    if (($row['userStatus'] == 0) && ($row['dentistStatus'] == 1)) {
                                                        echo "Cancel by Patient";
                                                    }

                                                    if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 0)) {
                                                        echo "Cancel by Dentist";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="visible-md visible-lg hidden-sm hidden-xs">
                                                        <?php if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) { ?>
                                                            <a href="appointment-list.php?id=<?php echo $row['id']; ?>&completed=update" onClick="return confirm('Is the appointment completed?')" class="btn btn-transparent btn-xs tooltips" title="Complete Appointment" tooltip-placement="top" tooltip="Complete">
                                                                <i class="fa fa-check"></i>
                                                            </a>
                                                        <?php } else {
                                                            echo "Completed";
                                                        } ?>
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
                    <!-- end: BASIC EXAMPLE -->
                    <!-- end: SELECT BOXES -->
                </div>
            </div>
        </div>
        <!-- start: FOOTER -->
        <?php include('include/footer.php'); ?>
        <!-- end: FOOTER -->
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
    <!-- end: JavaScript Event Handlers for this page -->
    <!-- end: CLIP-TWO JAVASCRIPTS -->
</body>
</html>
