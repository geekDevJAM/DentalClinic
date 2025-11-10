<?php
include_once('include/config.php');
if(isset($_POST['submit']))
{
$fname=$_POST['full_name'];
$birthdate=$_POST['birthdate'];
$address=$_POST['address'];
$city=$_POST['city'];
$gender=$_POST['gender'];
$contact=$_POST['contact'];
$medhistory=$_POST['medhistory'];
$email=$_POST['email'];
$password=md5($_POST['password']);
$query=mysqli_query($con,"insert into users(fullName,birthdate,address,city,gender,contact,medhistory,email,password) 
values('$fname','$birthdate','$address','$city','$gender','$contact','$medhistory','$email','$password')");

if($query)
{
	echo "<script>alert('Successfully Registered. You can login now');</script>";
	header('location:index.php');
}
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Patient Registration</title>

    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="icon" type="image/x-icon" href="ignacio dental logo.jpg">
	<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />

    <script type="text/javascript">
        function valid() {
            if (document.registration.password.value != document.registration.password_again.value) {
                alert("Password and Confirm Password Field do not match  !!");
                document.registration.password_again.focus();
                return false;
            }
            return true;
        }
    </script>

</head>

<body class="login">
    <!-- start: REGISTRATION -->
    <div class="row">
        <div class="main-login col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
            <div class="logo margin-top-30">
                <a href="../../index.html">
                    <h2>HOME | Patient Registration</h2>
                </a>
            </div>
            <!-- start: REGISTER BOX -->
            <div class="box-register">
                <form name="registration" id="registration" method="post" onSubmit="return valid();">
                    <fieldset>
                        <legend>
                            Sign Up
                        </legend>
                        <p>
                            Enter your personal details below:
                        </p>
                        <div class="form-group">
                            <input type="text" class="form-control" name="full_name" placeholder="Full Name" required>
                        </div>
                        <div class="form-group">
                            <label for="BirthDate">Birthdate</label>
                            <input type="date" name="birthdate" class="form-control" placeholder="YYYY-MM-DD" required="true" value="<?php echo isset($_POST['birthdate']) ? $_POST['birthdate'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="address" placeholder="Address" required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="city" placeholder="City" required>
                        </div>
                        <div class="form-group">
                            <label class="block">
                                Gender
                            </label>
                            <div class="clip-radio radio-primary">
                                <input type="radio" id="rg-female" name="gender" value="Female">
                                <label for="rg-female">
                                    Female
                                </label>
                                <input type="radio" id="rg-male" name="gender" value="Male">
                                <label for="rg-male">
                                    Male
                                </label>
                                <input type="radio" id="rg-pfnts" name="gender" value="Prefer not to say">
                                <label for="rg-pfnts">
                                    Prefer not to say
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <textarea name="medhistory" class="form-control" placeholder="Enter medical history (N/A if None)" required="true"></textarea>
                        </div>
                        <p>
                            Enter your account details below:
                        </p>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="text" class="form-control" name="contact" placeholder="Contact No." required>
                                <i class="fa fa-phone"></i></span>
                        </div>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="email" class="form-control" name="email" id="email" onBlur="userAvailability()" placeholder="Email" required>
                                <i class="fa fa-envelope"></i> </span>
                            <span id="user-availability-status1" style="font-size:12px;"></span>
                        </div>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <i class="fa fa-lock"></i> </span>
                        </div>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="password" class="form-control" id="password_again" name="password_again" placeholder="Confirm Password" required>
                                <i class="fa fa-lock"></i> </span>
                        </div>
                        <div class="form-group">
							<div class="checkbox clip-check check-primary">
								<input type="checkbox" id="agree" value="agree">
								<label for="agree">
									I agree to 
									<a href="#" data-toggle="modal" data-target="#termsModal" style="text-decoration: underline;">Terms & Conditions</a>
								</label>
							</div>
						</div>

                        <div class="form-actions">
                            <p>
                                Already have an account?
                                <a href="index.php">
                                    Log-in
                                </a>
                            </p>
                            <button type="submit" class="btn btn-primary pull-right" id="submit" name="submit" disabled>
                                Submit <i class="fa fa-arrow-circle-right"></i>
                            </button>
                        </div>
                    </fieldset>
                </form>

                <div class="copyright">
                    &copy; <span class="current-year"></span><span class="text-bold text-uppercase"> SPARK</span>. <span>All rights reserved</span>
                </div>

				<!-- Modal for Terms and Conditions -->
				<div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
					<div class="modal-dialog" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="termsModalLabel"><b>Terms & Conditions</b></h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<!-- Your Terms and Conditions content goes here -->
								<p><b>Terms and Conditions for Dr. Ignacio Dental Clinic's Online Appointment and Record-Keeping System</b>
									<br><br>1. Introduction<br>
										By accessing or using Dr. Ignacio Dental Clinic’s online appointment and record-keeping system, you agree to comply with and be bound by the following Terms and Conditions. This system is designed to streamline clinic operations, enhance patient care, and provide a more efficient way of managing appointments and patient records. These Terms apply to all users, including patients, dentists, clinic staff, and administrators.

										<br><br>2. Purpose and Scope<br>
										The Dr. Ignacio Dental Clinic's online appointment and record-keeping system is designed to:
										Allow patients to schedule and manage appointments online.
										Provide authorized personnel (dentists and staff) with access to patient records.
										Streamline administrative tasks, ensuring accurate and up-to-date patient information.
										Maintain secure and confidential patient records.
										This system is specifically tailored for the operations of Dr. Ignacio Dental Clinic and may not be applicable to other clinics unless customized further. The use of this system is limited to the scope outlined herein.

										<br><br>3. User Access<br>
										To use this system, you must register and create an account. Depending on your role (patient, dentist, clinic staff, or administrator), your access to the system's features may differ. You are responsible for maintaining the confidentiality of your login credentials and for all activities that occur under your account.

										<br><br>4. User Responsibilities<br>
										Patients are responsible for providing accurate and up-to-date information during registration and for managing their appointment requests, cancellations, and personal data updates.
										Dentists and staff are responsible for maintaining the integrity of patient records, updating information as necessary, and ensuring compliance with clinic policies.
										All users must agree to maintain the confidentiality of patient records and comply with the clinic’s privacy policies.
										
										<br><br>5. Appointment Scheduling and Management<br>
										Patients can request appointments based on available time slots, which will be confirmed or declined by clinic staff.
										Both patients and clinic staff will receive automatic notifications of appointment confirmations, changes, or cancellations.
										Appointment cancellations are allowed, subject to the clinic's cancellation policy.

										<br><br>6. Data Privacy and Security<br>
										Patient data is stored securely within the system, including personal information, medical history, and treatment records.<br>
										The system uses role-based access control to ensure that only authorized users can access specific information.
										Users must take reasonable steps to protect their login credentials and ensure that unauthorized persons do not access their accounts.
										The clinic will implement reasonable security measures to protect user data; however, users should be aware of potential risks, including cyberattacks or data breaches.
										
										<br><br>7. Limitations of the System<br>
										This system is designed exclusively for Dr. Ignacio Dental Clinic. Its functionality is currently limited to the needs of the clinic and may not be applicable to other healthcare providers unless customized.
										The system requires a stable internet connection for optimal performance. Any disruptions in connectivity may affect the system’s functionality.
										The current version of the system does not support integration with third-party tools such as external billing software or health management systems.

										<br><br>8. Terms of Use<br>
										By using this system, you agree to follow all rules, policies, and guidelines set forth by Dr. Ignacio Dental Clinic.
										You agree not to misuse the system or attempt to gain unauthorized access to any part of the system.
										The clinic reserves the right to modify, suspend, or terminate user access if there is a violation of these Terms.
										
										<br><br>9. Liability Disclaimer<br>
										Dr. Ignacio Dental Clinic is not liable for:<br>

										Any loss of data or disruption in service caused by technical issues, internet connectivity problems, or any other unforeseen circumstances.
										Any unauthorized access to user accounts due to failure on the part of the user to protect login credentials.
										Damages resulting from the use or inability to use the system, except where required by law.
										
										<br><br>10. Modifications to the Terms<br>
										Dr. Ignacio Dental Clinic reserves the right to modify or update these Terms and Conditions at any time. All changes will be posted on the system’s website or communicated through the system itself. Continued use of the system after such changes constitutes your acceptance of the updated Terms.

										<br><br>11. Governing Law<br>
										These Terms and Conditions are governed by the laws of the jurisdiction in which Dr. Ignacio Dental Clinic operates. Any disputes arising out of or in connection with the use of this system will be resolved in accordance with the applicable laws.

										<br><br>12. Contact Information<br>
										For any questions or concerns regarding these Terms and Conditions, please contact Dr. Ignacio Dental Clinic at:

								<br><b>Dr. Ignacio Dental Clinic</b><br>
								<b>Email:</b> info@ignaciodentalclinic.com<br>
								<b>Phone:</b> 0969 - 420 - 4101 <br>
								<b>Address:</b> Km 21 Grandrial Building, Mc Arthur Highway, Ibayo, Marilao, Bulacan <br>

								<br><b>Acknowledgment and Agreement</b><br>
								By using the online appointment and record-keeping system, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.</p>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							</div>
						</div>
					</div>
				</div>

            </div>

        </div>
    </div>
    <script src="vendor/jquery/jquery.min.js"></script>
	<script src="vendor/popper/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="vendor/jquery-validation/jquery.validate.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/login.js"></script>
    <script>
        jQuery(document).ready(function() {
            Main.init();
            Login.init();
        });
    </script>

    <script>
        function userAvailability() {
            $("#loaderIcon").show();
            jQuery.ajax({
                url: "check_availability.php",
                data: 'email=' + $("#email").val(),
                type: "POST",
                success: function(data) {
                    $("#user-availability-status1").html(data);
                    $("#loaderIcon").hide();
                },
                error: function() {}
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            var agreeCheckbox = document.getElementById('agree');
            var submitButton = document.getElementById('submit');

            // Initially disable the submit button if the checkbox is unchecked
            if (!agreeCheckbox.checked) {
                submitButton.disabled = true;
            }

            // Monitor the checkbox state and enable/disable the submit button
            agreeCheckbox.addEventListener('change', function() {
                submitButton.disabled = !agreeCheckbox.checked;
            });
        });
    </script>

</body>
<!-- end: BODY -->
</html>