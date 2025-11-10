<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | View Patients</title>
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="icon" type="image/x-icon" href="ignacio dental logo.jpg">
    <link rel="stylesheet" href="vendor/animate.css/animate.min.css">
    <link rel="stylesheet" href="vendor/perfect-scrollbar/perfect-scrollbar.min.css">
    <link rel="stylesheet" href="vendor/switchery/switchery.min.css">
    <link rel="stylesheet" href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css">
    <link rel="stylesheet" href="vendor/select2/select2.min.css">
    <link rel="stylesheet" href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css">
    <link rel="stylesheet" href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css">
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
                <!-- PAGE TITLE -->
                <section id="page-title">
                    <div class="row">
                        <div class="col-sm-8">
                            <h1 class="mainTitle">Admin | View Patients</h1>
                        </div>
                        <ol class="breadcrumb">
                            <li><span>Admin</span></li>
                            <li class="active"><span>View Patients</span></li>
                        </ol>
                    </div>
                </section>
                
                <!-- PATIENT DETAILS -->
                <div class="container-fluid container-fullw bg-white">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="over-title margin-bottom-15">View <span class="text-bold">Patients</span></h5>
                            <?php
                            $vid = $_GET['viewid'];
                            $ret = mysqli_query($con, "SELECT * FROM users WHERE id='$vid'");
                            while ($row = mysqli_fetch_array($ret)) {
                            ?>
                            <table border="1" class="table table-bordered">
                                <tr align="center">
                                    <td colspan="4" style="font-size:20px;color:blue">Patient Details</td>
                                </tr>
                                <tr>
                                    <th>Patient Name</th>
                                    <td><?php echo $row['fullName']; ?></td>
                                    <th>Patient Email</th>
                                    <td><?php echo $row['email']; ?></td>
                                </tr>
                                <tr>
                                    <th>Patient Mobile Number</th>
                                    <td><?php echo $row['contact']; ?></td>
                                    <th>Patient Address</th>
                                    <td><?php echo $row['address']; ?></td>
                                </tr>
                                <tr>
                                    <th>Patient Gender</th>
                                    <td><?php echo $row['gender']; ?></td>
                                    <th>Patient Birthdate</th>
                                    <td><?php echo $row['birthdate']; ?></td>
                                </tr>
                                <tr>
                                    <th>Patient Medical History (if any)</th>
                                    <td><?php echo $row['medhistory']; ?></td>
                                    <th>Patient Registration Date</th>
                                    <td><?php echo $row['regDate']; ?></td>
                                </tr>
                            </table>
                            <?php } ?>
                            
                            <!-- MEDICAL HISTORY -->
                            <?php
                            $ret = mysqli_query($con, "SELECT * FROM tblmedicalhistory WHERE PatientID='$vid'");
                            $cnt = 1;
                            ?>
                            <table class="table table-bordered">
                                <tr align="center">
                                    <th colspan="7">Dental History</th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    <th>Procedure</th>
                                    <th>Tooth Affected</th>
                                    <th>Diagnosis</th>
                                    <th>Treatment Plan</th>
                                    <th>Prescription</th>
                                    <th>Visit Date</th>
                                </tr>
                                <?php while ($row = mysqli_fetch_array($ret)) { ?>
                                <tr>
                                    <td><?php echo $cnt++; ?></td>
                                    <td><?php echo $row['service']; ?></td>
                                    <td><?php echo $row['toothAffected']; ?></td>
                                    <td><?php echo $row['diagnosis']; ?></td>
                                    <td><?php echo $row['treatmentPlan']; ?></td>
                                    <td><?php echo $row['MedicalPres']; ?></td>
                                    <td><?php echo $row['CreationDate']; ?></td>
                                </tr>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <?php include('include/footer.php'); ?>
    <?php include('include/setting.php'); ?>
</div>

<!-- JAVASCRIPTS -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/modernizr/modernizr.js"></script>
<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="vendor/switchery/switchery.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/form-elements.js"></script>
<script>
    jQuery(document).ready(function() {
        Main.init();
        FormElements.init();
    });
</script>
</body>
</html>