<?php
session_start();
// error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

if (isset($_SESSION['branch']) && isset($_SESSION['purpose']) && isset($_SESSION['dentistid']) && isset($_SESSION['fees'])) {
    // Access session values
    $branch = $_SESSION['branch'];
    $purpose = $_SESSION['purpose'];
    $dentistid = $_SESSION['dentistid'];
    $fees = $_SESSION['fees'];
} else {
    // Handle the case where session values are not set (e.g., redirect or show an error)
    echo "Error: Session data not found!";
    exit;
}

if (isset($_POST['submit'])) {
    $userid = $_SESSION['id']; 
    $appdate = $_POST['appdate'];
    $time = $_POST['apptime'];
    $userstatus = 1;
    $dentstatus = 1;

    $query = "INSERT INTO appointment(branch, purpose, dentistId, userId, appointmentFees, appointmentDate, appointmentTime, userStatus, dentistStatus) 
              VALUES ('$branch', '$purpose', '$dentistid', '$userid', '$fees', '$appdate', '$time', '$userstatus', '$dentstatus')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Your appointment has been successfully booked.');</script>";
        header("Location: appointment-history.php");
        exit;
    } else {
        $error = mysqli_error($con);
        echo "<script>alert('Error Scheduling Your Appointment: $error');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User | Schedule Appointment</title>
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

    <script>
        function getbranch(val) {
            $.ajax({
                type: "POST",
                url: "get_dentist.php",
                data: 'branchId=' + val,
                success: function(data) {
                    $("#dentistname").html(data);
                }
            });
        }

        function getfee(val) {
            $.ajax({
                type: "POST",
                url: "get_dentist.php",
                data: 'dentist=' + val,
                success: function(data) {
                    $("#fees").html(data);
                }
            });
        }
    </script>
</head>
<body>
    <div id="app">
        <?php include('include/sidebar.php'); ?>
        <div class="app-content">
            <?php include('include/header.php'); ?>

            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">User | Schedule Appointment</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>User</span></li>
                                <li class="active"><span>Schedule Appointment</span></li>
                            </ol>
                        </div>
                    </section>

                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row margin-top-30">
                                    <div class="col-lg-8 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Schedule Appointment</h5>
                                            </div>
                                            <div class="panel-body">
                                                <p style="color:red;">
                                                    <?php echo htmlentities($_SESSION['msg1']); ?>
                                                    <?php echo htmlentities($_SESSION['msg1'] = ""); ?>
                                                </p>
                                                <form role="form" name="book" method="post">
                                                    <div class="form-group">
                                                        <label for="ClinicBranch">Clinic Branch</label>
                                                        <select name="branch" class="form-control" onChange="getbranch(this.value);" required="required">
                                                            <option value="">Select Branch</option>
                                                            <?php 
                                                            $ret = mysqli_query($con, "SELECT * FROM clinicbranch");
                                                            while ($row = mysqli_fetch_array($ret)) { ?>
                                                                <option value="<?php echo htmlentities($row['branchName']); ?>">
                                                                    <?php echo htmlentities($row['branchName']); ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="Dentist">Dentists</label>
                                                        <select name="dentistid" class="form-control" id="dentistname" onChange="getfee(this.value);" required="required">
                                                            <option value="">Choose Your Dentist</option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="consultancyfees">Appointment Fees</label>
                                                        <select name="fees" class="form-control" id="fees" readonly="readonly"></select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="AppointmentPurpose">Appointment Purpose</label>
                                                        <select name="purpose" class="form-control" required="required">
                                                            <option value="">Select Purpose</option>
                                                            <?php 
                                                            $query = mysqli_query($con, "SELECT services FROM clinicservices");
                                                            while ($row = mysqli_fetch_array($query)) { ?>
                                                                <option value="<?php echo htmlentities($row['services']); ?>">
                                                                    <?php echo htmlentities($row['services']); ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="AppointmentDate">Date</label>
                                                        <input class="form-control datepicker" name="appdate" required="required" data-date-format="yyyy-mm-dd">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="Appointmenttime">Time</label>
                                                        <input class="form-control" name="apptime" id="timepicker1" required="required">
                                                    </div>

                                                    <button type="submit" name="submit" class="btn btn-o btn-primary">Submit</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include('include/footer.php'); ?>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
    <script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
    <script src="vendor/autosize/autosize.min.js"></script>
    <script src="vendor/selectFx/classie.js"></script>
    <script src="vendor/selectFx/selectFx.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/form-elements.js"></script>
    <script>
        jQuery(document).ready(function() {
            Main.init();
            FormElements.init();
        });

        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            startDate: '-3d'
        });

        $('#timepicker1').timepicker();
    </script>
</body>
</html>
