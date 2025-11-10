<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();
$did = intval($_GET['id']);

if (isset($_POST['submit'])) {
    $deploybranch = $_POST['deploymentbranch'];
    $dentfee = $_POST['dentfee'];
    $sql = mysqli_query($con, "UPDATE dentists SET branchDeployment='$deploybranch', dentFees='$dentfee' WHERE id='$did'");
    
    if ($sql) {
        $msg = "Dentist Details Updated Successfully";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admin | Edit Dentist Details</title>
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
            <!-- start: MENU TOGGLER FOR MOBILE DEVICES -->

            <!-- end: TOP NAVBAR -->
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <!-- start: PAGE TITLE -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Admin | Edit Dentist Details</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li>
                                    <span>Admin</span>
                                </li>
                                <li class="active">
                                    <span>Edit Dentist Details</span>
                                </li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->
                    <!-- start: BASIC EXAMPLE -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <h5 style="color: green; font-size:18px;">
                                    <?php if ($msg) { echo htmlentities($msg); } ?>
                                </h5>
                                <div class="row margin-top-30">
                                    <div class="col-lg-8 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Edit Dentist Info</h5>
                                            </div>
                                            <div class="panel-body">
                                                <?php
                                                $sql = mysqli_query($con, "SELECT * FROM dentists WHERE id='$did'");
                                                while ($data = mysqli_fetch_array($sql)) {
                                                ?>
                                                    <h4>Doctor <?php echo htmlentities($data['dentName']); ?>'s Profile</h4>
                                                    <p><b>Dentist ID: </b><?php echo htmlentities($data['id']); ?></p>
                                                    <p><b>Profile Reg. Date: </b><?php echo htmlentities($data['creationDate']); ?></p>
                                                    <?php if ($data['updationDate']) { ?>
                                                        <p><b>Profile Last Updation Date: </b><?php echo htmlentities($data['updationDate']); ?></p>
                                                    <?php } ?>
                                                    <hr />
                                                    <form role="form" name="adddoc" method="post" onSubmit="return valid();">
                                                        <div class="form-group">
                                                            <label for="Deploymentbranch">Branch Deployment</label>
                                                            <select name="deploymentbranch" class="form-control" required="required">
                                                                <option value="<?php echo htmlentities($data['branchDeployment']); ?>">
                                                                    <?php echo htmlentities($data['branchDeployment']); ?>
                                                                </option>
                                                                <?php
                                                                $ret = mysqli_query($con, "SELECT * FROM clinicbranch");
                                                                while ($row = mysqli_fetch_array($ret)) {
                                                                ?>
                                                                    <option value="<?php echo htmlentities($row['branchName']); ?>">
                                                                        <?php echo htmlentities($row['branchName']); ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="fess">Dentist Consultancy Fees</label>
                                                            <input type="text" name="dentfee" class="form-control" required="required" value="<?php echo htmlentities($data['dentFees']); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="doctorname">Dentist Name</label>
                                                            <input type="text" name="dentname" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['dentName']); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="address">Dentist Address</label>
                                                            <input type="text" name="dentadd" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['dentAdd']); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="fess">Dentist Contact no</label>
                                                            <input type="text" name="dentcontact" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['dentContact']); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="fess">Dentist Email</label>
                                                            <input type="email" name="dentemail" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['dentEmail']); ?>" />
                                                        </div>
                                                <?php } ?>
                                                <button type="submit" name="submit" class="btn btn-o btn-primary">Update</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end: BASIC EXAMPLE -->
                </div>
            </div>
        </div>
        <!-- start: FOOTER -->
        <?php include('include/footer.php'); ?>
        <!-- end: FOOTER -->

        <!-- start: SETTINGS -->
        <?php include('include/setting.php'); ?>
        <!-- end: SETTINGS -->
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
        jQuery(document).ready(function() {
            Main.init();
            FormElements.init();
        });
    </script>
</body>

</html>
