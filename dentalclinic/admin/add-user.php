<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$err_msg = "";  // Variable to store error message

if(isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $birthdate = $_POST['birthdate'];
    $useradd = $_POST['useradd'];
    $usercity = $_POST['usercity'];
    $usergender = $_POST['usergender'];
    $usercontact = $_POST['usercontact'];
    $medhistory = $_POST['medhistory'];
    $useremail = $_POST['useremail'];
    $userpass = md5($_POST['npass']);

    $sql = mysqli_query($con, "INSERT INTO users(fullName, birthdate, address, city, gender, contact, medhistory, email, password) 
                               VALUES('$fullname', '$birthdate', '$useradd', '$usercity', '$usergender', '$usercontact', '$medhistory', '$useremail', '$userpass')");
    
    if($sql) {
        echo "<script>alert('User info added Successfully');</script>";
        echo "<script>window.location.href = 'manage-users.php';</script>";
    } else {
        // Error handling if insertion fails
        $err_msg = "Failed to add user. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Add User</title>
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
        // Real-time password match checking
        function checkPasswordMatch() {
            var password = document.adddoc.npass.value;
            var confirmPassword = document.adddoc.cfpass.value;
            var message = document.getElementById("password-match-message");
            var submitButton = document.getElementById("submit");

            if (password === confirmPassword) {
                message.style.color = "green";
                message.textContent = "Passwords match!";
                submitButton.disabled = false;  // Enable submit button
            } else {
                message.style.color = "red";
                message.textContent = "Passwords do not match!";
                submitButton.disabled = true;  // Disable submit button
            }
        }

        // Validate password match before form submission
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
                url: "check_user_availability.php",
                data: 'emailid=' + $("#useremail").val(),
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
                                <h1 class="mainTitle">Admin | Add Patient</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>Add PAtient</span></li>
                            </ol>
                        </div>
                    </section>

                    <!-- Display error message if insertion failed -->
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
                                                <h5 class="panel-title">Add Patient</h5>
                                            </div>
                                            <div class="panel-body">
                                                <form role="form" name="adddoc" method="post" onSubmit="return valid();">
                                                    <!-- Full Name -->
                                                    <div class="form-group">
                                                        <label for="fullname">Full Name</label>
                                                        <input type="text" name="fullname" class="form-control" placeholder="Enter Patient Full Name" required="true" value="<?php echo isset($_POST['fullname']) ? $_POST['fullname'] : ''; ?>">
                                                    </div>

                                                    <!-- Birthdate -->
                                                    <div class="form-group">
                                                        <label for="BirthDate">Birthdate</label>
                                                        <input type="date" name="birthdate" class="form-control" placeholder="YYYY-MM-DD" required="true" value="<?php echo isset($_POST['birthdate']) ? $_POST['birthdate'] : ''; ?>">
                                                    </div>

                                                    <!-- Address -->
                                                    <div class="form-group">
                                                        <label for="address">Address</label>
                                                        <textarea name="useradd" class="form-control" placeholder="Enter House No., Street, Barangay" required="true"><?php echo isset($_POST['useradd']) ? $_POST['useradd'] : ''; ?></textarea>
                                                    </div>

                                                    <!-- City -->
                                                    <div class="form-group">
                                                        <label for="fees">City</label>
                                                        <input type="text" name="usercity" class="form-control" placeholder="Enter Municipality/City" required="true" value="<?php echo isset($_POST['usercity']) ? $_POST['usercity'] : ''; ?>">
                                                    </div>

                                                    <!-- Gender -->
                                                    <div class="form-group">
                                                        <label for="usergender">Gender</label>
                                                        <select name="usergender" id="usergender" class="form-control" required>
                                                            <option value="" disabled selected>Select Gender</option>
                                                            <option value="Male" <?php echo (isset($_POST['usergender']) && $_POST['usergender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                                            <option value="Female" <?php echo (isset($_POST['usergender']) && $_POST['usergender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                                            <option value="Prefer not to say" <?php echo (isset($_POST['usergender']) && $_POST['usergender'] == 'Prefer not to say') ? 'selected' : ''; ?>>Prefer not to say</option>
                                                        </select>
                                                    </div>

                                                    <!-- Contact Number -->
                                                    <div class="form-group">
                                                        <label for="contactno">Contact Number</label>
                                                        <input type="text" name="usercontact" class="form-control" placeholder="Enter Contact Number" required="true" value="<?php echo isset($_POST['usercontact']) ? $_POST['usercontact'] : ''; ?>">
                                                    </div>

                                                    <!-- Medical History -->
                                                    <div class="form-group">
                                                        <label for="address">Medical History</label>
                                                        <textarea name="medhistory" class="form-control" placeholder="Enter medical history (N/A if None)" required="true"><?php echo isset($_POST['medhistory']) ? $_POST['medhistory'] : ''; ?></textarea>
                                                    </div>

                                                    <!-- Email -->
                                                    <div class="form-group">
                                                        <label for="email">Patient Email</label>
                                                        <input type="email" id="useremail" name="useremail" class="form-control" placeholder="Enter Email" required="true" onBlur="checkemailAvailability()" value="<?php echo isset($_POST['useremail']) ? $_POST['useremail'] : ''; ?>">
                                                        <span id="email-availability-status"></span>
                                                    </div>

                                                    <!-- Password -->
                                                    <div class="form-group">
                                                        <label for="exampleInputPassword1">Password</label>
                                                        <input type="password" name="npass" class="form-control" placeholder="New Password" required="true">
                                                    </div>

                                                    <!-- Confirm Password -->
                                                    <div class="form-group">
                                                        <label for="exampleInputPassword2">Confirm Password</label>
                                                        <input type="password" name="cfpass" class="form-control" placeholder="Confirm Password" required="true" onkeyup="checkPasswordMatch()">
                                                        <span id="password-match-message"></span>
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <button type="submit" name="submit" id="submit" class="btn btn-o btn-primary" disabled>Submit</button>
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
        </div>
        <!-- FOOTER -->
        <?php include('include/footer.php'); ?>
    </div>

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