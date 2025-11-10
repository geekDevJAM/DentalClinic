<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();


if (isset($_POST['submit'])) {
    $vid = $_GET['viewid'];
    $proc = $_POST['proc'];
    $tooth = $_POST['tooth'];
    $diag = $_POST['diag'];
    $plan = $_POST['plan'];
    $pres = $_POST['pres'];

    // Prepare the query
    $query = mysqli_query($con, "INSERT INTO tblmedicalhistory (PatientID, service, toothAffected, diagnosis, treatmentPlan, MedicalPres)
                              VALUES ('$vid', '$proc', '$tooth', '$diag', '$plan', '$pres')");

    // Check if the query was successful
    if ($query) {
        echo '<script>alert("Medical history has been added.")</script>';
        echo "<script>window.location.href ='manage-patient.php'</script>";
    } else {
        // Capture and display the error if the query fails
        $error = mysqli_error($con);
        echo '<script>alert("Something went wrong: ' . $error . '")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dentist | View Patients</title>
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
                                <h1 class="mainTitle">Dentist | View Patients</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Dentist</span></li>
                                <li class="active"><span>View Patients</span></li>
                            </ol>
                        </div>
                    </section>
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="over-title margin-bottom-15"><span class="text-bold">Patient</span></h5>
                                <?php
                                $vid = $_GET['viewid'];
                                $ret = mysqli_query($con, "select * from users where id='$vid'");
                                $cnt = 1;
                                while ($row = mysqli_fetch_array($ret)) {
                                ?>
                                    <table border="1" class="table table-bordered">
                                        <tr align="center">
                                            <td colspan="4" style="font-size:20px;color:blue">Patient Details</td>
                                        </tr>
                                        <tr>
                                            <th scope>Patient Name</th>
                                            <td><?php echo $row['fullName']; ?></td>
                                            <th scope>Patient Email</th>
                                            <td><?php echo $row['email']; ?></td>
                                        </tr>
                                        <tr>
                                            <th scope>Patient Mobile Number</th>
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
                                            <th>Patient Medical History(if any)</th>
                                            <td><?php echo $row['medhistory']; ?></td>
                                            <th>Patient Reg Date</th>
                                            <td><?php echo $row['regDate']; ?></td>
                                        </tr>
                                    </table>
                                <?php } ?>

                                <?php
                                $ret = mysqli_query($con, "select * from tblmedicalhistory where PatientID='$vid'");
                                ?>
                                <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <tr align="center">
                                        <th colspan="8">Appointment History</th>
                                    </tr>
                                    <tr>
                                        <th>#</th>
                                        <th>Procedure</th>
                                        <th>Diagnosis</th>
                                        <!-- <th>Prescription</th> -->
                                        <th>Visit Date</th>
                                    </tr>
                                    <?php  
                                    while ($row = mysqli_fetch_array($ret)) { 
                                    ?>
                                        <tr>
                                            <td><?php echo $cnt; ?></td>
                                            <td><?php echo $row['service']; ?></td>
                                            <td><?php echo $row['diagnosis']; ?></td>
                                           
                                            <td><?php echo $row['CreationDate']; ?></td>
                                        </tr>
                                    <?php 
                                        $cnt = $cnt + 1;
                                    } 
                                    ?>
                                </table>

                                <p align="center">
                                    <button class="btn btn-primary waves-effect waves-light w-lg" data-toggle="modal" data-target="#myModal">Add Dental Record</button>
                                </p>

                                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Add Dental Record</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table table-bordered table-hover data-tables">
                                                    <form method="post" name="submit">
                                                        
                                                        <tr>
                                                            <th>Diagnosis:</th>
                                                            <td>
                                                                <input name="diag" placeholder="Diagnosis" class="form-control wd-450" required="true">
                                                            </td>
                                                        </tr>
                                                        <tr>

                                                        <tr>
                                                            <th>Procedure:</th>
                                                            <td>
                                                                <select name="proc" class="form-control wd-450" required="true">
                                                                    <option value="">Select Procedure</option>
                                                                    <?php
                                                                    $ret = mysqli_query($con, "select * from clinicservices");
                                                                    while ($row = mysqli_fetch_array($ret)) {
                                                                    ?>
                                                                        <option value="<?php echo htmlentities($row['services']); ?>">
                                                                            <?php echo htmlentities($row['services']); ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                       
                                                       
                                                </table>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
