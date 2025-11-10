<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$err_msg = "";  // Variable to store error message

if(isset($_POST['submit']))
{
    $deploybranch = $_POST['deploymentbranch'];
    $staffname = $_POST['staffname'];
    $staffadd = $_POST['staffadd'];
    $staffcontact = $_POST['staffcontact'];
    $staffemail = $_POST['staffemail'];
    $password = md5($_POST['npass']);
    
    // Insert into the database
    $sql = mysqli_query($con,"INSERT INTO staffs (branchDeployment, staffname, staffadd, staffcontact, staffemail, password) 
                               VALUES ('$deploybranch', '$staffname', '$staffadd', '$staffcontact', '$staffemail', '$password')");
    
    if ($sql) {
        echo "<script>alert('Staff info added Successfully');</script>";
        echo "<script>window.location.href = 'manage-staffs.php';</script>";
    } else {
        // Error handling if insertion fails
        $err_msg = "Failed to add staff. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Add Staff</title>
    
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
        // Password Matching Check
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

        // Validate form before submission
        function valid() {
            if (document.adddoc.npass.value !== document.adddoc.cfpass.value) {
                alert("Password and Confirm Password Fields do not match!");
                document.adddoc.cfpass.focus();
                return false;
            }
            return true;
        }

        // Check email availability via AJAX
        function checkemailAvailability() {
            $("#loaderIcon").show();
            jQuery.ajax({
                url: "check_staff_availability.php",
                data: 'emailid=' + $("#staffemail").val(),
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
                    <!-- Page Title -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Admin | Add Staff</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>Add Staff</span></li>
                            </ol>
                        </div>
                    </section>

                    <!-- Error Handling -->
                    <?php if ($err_msg): ?>
                        <div class="alert alert-danger">
                            <?php echo $err_msg; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Form to Add Staff -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row margin-top-30">
                                    <div class="col-lg-8 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Add Staff</h5>
                                            </div>
                                            <div class="panel-body">
                                                <form role="form" name="adddoc" method="post" onSubmit="return valid();">
                                                    
                                                    <!-- Deployment Branch -->
                                                    <div class="form-group">
                                                        <label for="DeploymentBranch">Staff Deployment Branch</label>
                                                        <select name="deploymentbranch" class="form-control" required="true">
                                                            <option value="">Select Branch</option>
                                                            <?php 
                                                            $ret = mysqli_query($con, "SELECT * FROM clinicbranch");
                                                            while($row = mysqli_fetch_array($ret)) { ?>
                                                                <option value="<?php echo htmlentities($row['branchName']);?>">
                                                                    <?php echo htmlentities($row['branchName']);?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <!-- Staff Name -->
                                                    <div class="form-group">
                                                        <label for="staffname">Staff Name</label>
                                                        <input type="text" name="staffname" class="form-control" placeholder="Enter Staff Name" required="true">
                                                    </div>

                                                    <!-- Staff Address -->
                                                    <div class="form-group">
                                                        <label for="staffadd">Staff Address</label>
                                                        <textarea name="staffadd" class="form-control" placeholder="Enter Staff Address" required="true"></textarea>
                                                    </div>

                                                    <!-- Staff Contact -->
                                                    <div class="form-group">
                                                        <label for="staffcontact">Staff Contact no</label>
                                                        <input type="text" name="staffcontact" class="form-control" placeholder="Enter Staff Contact no" required="true">
                                                    </div>

                                                    <!-- Staff Email -->
                                                    <div class="form-group">
                                                        <label for="staffemail">Staff Email</label>
                                                        <input type="email" id="staffemail" name="staffemail" class="form-control" placeholder="Enter Staff Email" required="true" onBlur="checkemailAvailability()">
                                                        <span id="email-availability-status"></span>
                                                    </div>

                                                    <!-- Password -->
                                                    <div class="form-group">
                                                        <label for="npass">Password</label>
                                                        <input type="password" name="npass" class="form-control" placeholder="New Password" required="true">
                                                    </div>

                                                    <!-- Confirm Password -->
                                                    <div class="form-group">
                                                        <label for="cfpass">Confirm Password</label>
                                                        <input type="password" name="cfpass" class="form-control" placeholder="Confirm Password" required="true" oninput="checkPasswordMatch()">
                                                        <span id="password-match-message"></span>
                                                    </div>

                                                    <!-- Submit Button -->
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

            <!-- Footer -->
            <?php include('include/footer.php'); ?>
        </div>
    </div>

    <!-- Scripts -->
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
