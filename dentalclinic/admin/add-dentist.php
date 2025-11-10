<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$err_msg = "";  // Variable to store error message

if (isset($_POST['submit'])) {
    $deploybranch = $_POST['deploymentbranch'];
    $dentname = $_POST['dentname'];
    $dentadd = $_POST['dentadd'];
    $dentfee = $_POST['dentfee'];
    $dentcontact = $_POST['dentcontact'];
    $dentemail = $_POST['dentemail'];
    $password = md5($_POST['npass']);
    
    // Perform the database insert query
    $sql = mysqli_query($con, "INSERT INTO dentists (branchDeployment, dentName, dentAdd, dentFees, dentContact, dentEmail, password) 
        VALUES ('$deploybranch', '$dentname', '$dentadd', '$dentfee', '$dentcontact', '$dentemail', '$password')");
    
    if ($sql) {
        echo "<script>alert('Dentist info added Successfully');</script>";
        echo "<script>window.location.href ='manage-dentist.php';</script>";
    } else {
        // Display an error message if the insertion fails
        $err_msg = "Failed to add dentist. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Add Dentist</title>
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
    
    <script type="text/javascript">
        function valid() {
            if (document.adddoc.npass.value != document.adddoc.cfpass.value) {
                alert("Password and Confirm Password Field do not match !!");
                document.adddoc.cfpass.focus();
                return false;
            }
            return true;
        }

        function checkPasswordMatch() {
            var password = document.adddoc.npass.value;
            var confirmPassword = document.adddoc.cfpass.value;
            var errorMessage = document.getElementById("password-match-message");

            if (password === confirmPassword) {
                errorMessage.style.color = "green";
                errorMessage.textContent = "Passwords match!";
            } else {
                errorMessage.style.color = "red";
                errorMessage.textContent = "Passwords do not match!";
            }
        }

        function checkemailAvailability() {
            $("#loaderIcon").show();
            jQuery.ajax({
                url: "check_availability.php",
                data: 'emailid=' + $("#dentemail").val(),
                type: "POST",
                success: function (data) {
                    $("#email-availability-status").html(data);
                    $("#loaderIcon").hide();
                },
                error: function () {}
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
                                <h1 class="mainTitle">Admin | Add Dentist</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>Add Dentist</span></li>
                            </ol>
                        </div>
                    </section>

                    <!-- Display error message if there is any -->
                    <?php if ($err_msg): ?>
                        <div class="alert alert-danger">
                            <?php echo $err_msg; ?>
                        </div>
                    <?php endif; ?>

                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row margin-top-30">
                                    <div class="col-lg-8 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Add Dentist</h5>
                                            </div>
                                            <div class="panel-body">
                                                <form role="form" name="adddoc" method="post" onSubmit="return valid();">
                                                    <div class="form-group">
                                                        <label for="DeploymentBranch">Dentist Deployment Branch</label>
                                                        <select name="deploymentbranch" class="form-control" required="true">
                                                            <option value="">Select Branch</option>
                                                            <?php 
                                                            $ret = mysqli_query($con, "SELECT * FROM clinicbranch");
                                                            while ($row = mysqli_fetch_array($ret)) { ?>
                                                                <option value="<?php echo htmlentities($row['branchName']);?>">
                                                                    <?php echo htmlentities($row['branchName']);?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="dentistname">Dentist Name</label>
                                                        <input type="text" name="dentname" class="form-control" placeholder="Enter Dentist Name" required="true">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="address">Dentist Address</label>
                                                        <textarea name="dentadd" class="form-control" placeholder="Enter Dentist Address" required="true"></textarea>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="fees">Dentist Fees</label>
                                                        <input type="text" name="dentfee" class="form-control" placeholder="Enter Dentist Consultancy Fees" required="true">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="contactno">Dentist Contact no</label>
                                                        <input type="text" name="dentcontact" class="form-control" placeholder="Enter Dentist Contact no" required="true">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="email">Dentist Email</label>
                                                        <input type="email" id="dentemail" name="dentemail" class="form-control" placeholder="Enter Dentist Email id" required="true" onBlur="checkemailAvailability()">
                                                        <span id="email-availability-status"></span>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="exampleInputPassword1">Password</label>
                                                        <input type="password" name="npass" class="form-control" placeholder="New Password" required="required">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="exampleInputPassword2">Confirm Password</label>
                                                        <input type="password" name="cfpass" class="form-control" placeholder="Confirm Password" required="required" oninput="checkPasswordMatch()">
                                                        <span id="password-match-message"></span>
                                                    </div>

                                                    <button type="submit" name="submit" id="submit" class="btn btn-o btn-primary">Submit</button>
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
