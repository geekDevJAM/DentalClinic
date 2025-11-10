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
    <title>Staff | View Patients</title>
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css">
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
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color">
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
                                <h1 class="mainTitle">Staff | Appointment Information</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Staff</span></li>
                                <li class="active"><span>Appointment Information</span></li>
                            </ol>
                        </div>
                    </section>
                    <!-- Patient Appointment Details -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="over-title margin-bottom-15">Appointment <span class="text-bold">Form</span></h5>
                                <?php
                                $vid = $_GET['viewid'];
                                $ret = mysqli_query($con, "
                                SELECT 
                                    dentists.dentName AS dentname, 
                                    users.fullName AS pname, 
                                    newappointment.* 
                                FROM 
                                    newappointment 
                                JOIN 
                                    dentists ON dentists.id = newappointment.dentistId 
                                JOIN 
                                    users ON users.id = newappointment.userId 
                                WHERE newappointment.id = '$vid'"
                                );
                                while ($row = mysqli_fetch_array($ret)) {
                                ?>
                                <table border="1" class="table table-bordered">
                                    <tr align="center">
                                        <td colspan="4" style="font-size:20px;color:blue">Patient Appointment</td>
                                    </tr>
                                    <tr>
                                        <th>Patient Name</th>
                                        <td><?php echo $row['pname']; ?></td>
                                        <th>Patient Dentist</th>
                                        <td><?php echo $row['dentname']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Appointment Branch</th>
                                        <td><?php echo $row['branch']; ?></td>
                                        <th>Appointment Purpose</th>
                                        <td><?php echo $row['purpose']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Appointment Date</th>
                                        <td><?php echo $row['appointmentDate']; ?></td>
                                        <th>Appointment Time</th>
                                        <td><?php echo $row['appointmentTime']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Appointment Fee</th>
                                        <td><?php echo $row['appointmentFees']; ?></td>
                                        <th>Payment Method</th>
                                        <td><?php echo $row['payment_method']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Payment Receipt</th>
                                        <td>
                                            <?php
                                            // Base URL for your application
                                            $baseURL = 'http://localhost/ignacio/dentalclinic/';

                                            // Assuming $row['payment'] already includes the file name only (no path)
                                            $paymentPath = $baseURL . 'patient-portal/' . $row['payment'];

                                            // Check file existence using the server path
                                            $serverPath = '../patient-portal/' . $row['payment'];
                                            if (!empty($row['payment']) && file_exists($serverPath)) {
                                                echo '<img src="' . $paymentPath . '" alt="Payment Receipt" width="200" height="200" />';
                                            } else {
                                                echo "No payment receipt available or file missing.";
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                                <?php } ?>
                            </div>
                        </div>
                        <p align="center">
                            <button class="btn btn-primary waves-effect waves-light w-lg" onclick="approveAppointment()">Approve</button>
                            <button class="btn btn-o btn-danger" onclick="rejectAppointment()">Reject</button> <!-- Reject Button -->
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php include('include/footer.php'); ?>
    </div>

    <!-- JavaScript Files -->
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
    </script>
    
    <script>
    function approveAppointment() {
        // Get the appointment ID from the URL
        var urlParams = new URLSearchParams(window.location.search);
        var appointmentId = urlParams.get('viewid');  // Use 'viewid' to get the ID from the URL

        // Check if appointmentId is valid
        if (appointmentId) {
            // Send an AJAX request to the server to execute the PHP code
            fetch('approve-appointment.php?id=' + appointmentId + '&completed=update', {
                method: 'GET', // Ensure GET method if that's how you're handling the request
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to approve the appointment.');
                }
                return response.text(); // Change to response.json() if you're expecting JSON data
            })
            .then(data => {
                // On success, you can update the page or redirect
                alert('Appointment approved successfully!');
                // Optionally, you can redirect to another page after success:
                window.location.href = 'new-appointment.php';  // Redirect to appointment list
            })
            .catch(error => {
                // Handle error
                alert(error.message);
            });
        } else {
            alert("Appointment ID is missing.");
        }
    }
</script>



    <script>
        function rejectAppointment() {
        // Get the appointment ID from the URL
        var urlParams = new URLSearchParams(window.location.search);
        var appointmentId = urlParams.get('viewid');  // Use 'viewid' to get the ID from the URL

        // Check if appointmentId is valid
        if (appointmentId) {
            // Ask the user for a rejection reason
            var reason = prompt("Please provide a reason for rejecting the appointment:");

            // Check if reason is provided
            if (reason) {
                // Send an AJAX request to the server to execute the PHP code with the reason
                var xhr = new XMLHttpRequest();
                xhr.open("GET", "reject-appointment.php?id=" + appointmentId + "&reason=" + encodeURIComponent(reason) + "&cancelled=update", true);
                xhr.onload = function() {
                    if (xhr.status == 200) {
                        // On success, redirect or update the page
                        window.location.href = "new-appointment.php";  // Redirect to appointment list
                    } else {
                        // Handle error
                        alert("Failed to reject the appointment.");
                    }
                };
                xhr.send();
            } else {
                alert("Rejection reason is required.");
            }
        } else {
            alert("Appointment ID is missing.");
        }
    }
    </script>
</body>
</html>
