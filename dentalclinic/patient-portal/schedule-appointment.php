<?php
session_start();
// error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Fetch session variables
$response = [
    'branch' => $_SESSION['branch'] ?? null,
    'purpose' => $_SESSION['purpose'] ?? null,
    'dentistid' => $_SESSION['dentistid'] ?? null,
    'fees' => $_SESSION['fees'] ?? null,
    'appdate' => $_SESSION['appdate'] ?? null
];

// Output the session data as JSON
echo json_encode($response);

if (isset($_SESSION['branch']) && isset($_SESSION['purpose']) && isset($_SESSION['dentistid']) && isset($_SESSION['fees']) && isset($_SESSION['appdate'])) {
    // Access session values
    $branch = $_SESSION['branch'];
    $purpose = $_SESSION['purpose'];
    $dentistid = $_SESSION['dentistid'];
    $fees = $_SESSION['fees'];
    $appdate = $_SESSION['appdate'];
} else {
    // Handle the case where session values are not set (e.g., redirect or show an error)
   echo "<script>console.log('Error: Session data not found!');</script>";
    exit;
}

if (isset($_POST['submit'])) {
    $userid = $_SESSION['id'];
    $time = $_POST['apptime'];
    $paymentMethod = $_POST['payment_method'];
    $userstatus = 1;
    $dentstatus = 1;

    // File upload handling
    if ($_FILES['payment_receipt']['error'] == 0) {
        // File upload details
        $receiptImage = $_FILES['payment_receipt']['name'];
        $targetDir = "images/payment_receipts/"; // Directory to store payment receipts
        $fileTmpPath = $_FILES['payment_receipt']['tmp_name'];
        $targetFile = $targetDir . uniqid() . '_' . basename($receiptImage);
    
        // Validate file type
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if (!in_array($fileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            $_SESSION['msg'] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.';
        } else {
            if ($_FILES['payment_receipt']['size'] > 2 * 1024 * 1024) {
                $_SESSION['msg'] = 'File size exceeds the maximum limit of 2MB.';
            } else {
                // Attempt to upload the file
                if (move_uploaded_file($fileTmpPath, $targetFile)) {
                    $paymentPath = $targetFile;
    
                    // Validate appointment date and time
                    date_default_timezone_set('Asia/Manila');
                    $currentDateTime = new DateTime();
                    $appointmentDateTime = DateTime::createFromFormat('Y-m-d h:i A', $appdate . ' ' . $time);
                    
                    // ✅ Convert both to 24-hour format before comparison
                    $appointmentDateTimeFormatted = $appointmentDateTime->format('Y-m-d H:i:s');
                    $currentDateTimeFormatted = $currentDateTime->format('Y-m-d H:i:s');

                    if ($appointmentDateTime === false) {
                        $_SESSION['msg'] = 'Invalid date or time format.';
                    } else {
                        if ($appointmentDateTime < $currentDateTime) {
                            $_SESSION['msg'] = 'You cannot book an appointment for a past time. Please select a valid time.';
                        } else {
                            // Check if the selected time slot is already booked
                            $checkQuery = "
                            SELECT branch, dentistId, appointmentDate, appointmentTime 
                            FROM newappointment 
                            WHERE branch = '$branch' 
                            AND dentistId = '$dentistid' 
                            AND appointmentDate = '$appdate' 
                            AND appointmentTime = '$time'
                            
                            UNION ALL
                            
                            SELECT branch, dentistId, appointmentDate, appointmentTime 
                            FROM appointment 
                            WHERE branch = '$branch' 
                            AND dentistId = '$dentistid' 
                            AND appointmentDate = '$appdate' 
                            AND appointmentTime = '$time'
                        ";

                            $result = mysqli_query($con, $checkQuery);
    
                            if (mysqli_num_rows($result) > 0) {
                                $_SESSION['msg'] = 'The selected time slot is not available. Please choose a different time.';
                            } else {
                                // Proceed with booking the appointment
                                $query = "
                                INSERT INTO newappointment(
                                    branch, purpose, dentistId, userId, appointmentFees, 
                                    appointmentDate, appointmentTime, payment_method, payment, 
                                    userStatus, dentistStatus, guardianNotif, userNotif
                                ) 
                                VALUES (
                                    '$branch', '$purpose', '$dentistid', '$userid', '$fees', 
                                    '$appdate', '$time', '$paymentMethod', '$paymentPath', 
                                    '$userstatus', '$dentstatus', 0, 0
                                )
                            ";                            
                                if (mysqli_query($con, $query)) {
                                    $_SESSION['msg'] = 'Your appointment has been successfully booked and payment has been received.';
                                    header("Location: new-appointment.php");
                                    exit;
                                } else {
                                    $error = mysqli_error($con);
                                    $_SESSION['msg'] = 'Error scheduling your appointment: ' . $error;
                                }
                            }
                        }
                    }
                } else {
                    $_SESSION['msg'] = 'There was an error uploading your payment receipt. Please try again.';
                }
            }
        }
    } else {
        $_SESSION['msg'] = 'Error uploading file. Please try again.';
    }   
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient | Schedule Appointment</title>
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
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Patient | Schedule Appointment</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Patient</span></li>
                                <li class="active"><span>Schedule Appointment</span></li>
                            </ol>
                        </div>
                    </section>
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?>
                                <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>
                                <table class="table table-hover" id="sample-table-1">
                                    <thead>
                                        <tr>
                                            <th class="center">Patient #</th>
                                            <th>Dentist</th>
                                            <th>Appointment Date</th>
                                            <th>Appointment Time</th>
                                            <th>Current Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = mysqli_query($con, "
                                        (SELECT 
                                            u.fullName AS fname, 
                                            na.id, na.branch, na.purpose, na.dentistId, na.userId, 
                                            na.appointmentFees, na.appointmentDate, na.appointmentTime, 
                                            na.payment_method, na.payment, na.userStatus, na.dentistStatus, 
                                            d.dentName
                                        FROM newappointment na
                                        JOIN users u ON u.id = na.userId
                                        JOIN dentists d ON d.id = na.dentistId
                                        WHERE na.dentistId = '$dentistid'
                                        AND na.branch = '$branch'
                                        AND na.appointmentDate = '$appdate')

                                        UNION ALL

                                        (SELECT 
                                            u.fullName AS fname, 
                                            ap.id, ap.branch, ap.purpose, ap.dentistId, ap.userId, 
                                            ap.appointmentFees, ap.appointmentDate, ap.appointmentTime, 
                                            ap.payment_method, ap.payment, ap.userStatus, ap.dentistStatus, 
                                            d.dentName
                                        FROM appointment ap
                                        JOIN users u ON u.id = ap.userId
                                        JOIN dentists d ON d.id = ap.dentistId
                                        WHERE ap.dentistId = '$dentistid'
                                        AND ap.branch = '$branch'
                                        AND ap.appointmentDate = '$appdate')
                                        ");
                                                        
                                        $cnt = 1;
                                        while ($row = mysqli_fetch_array($sql)) {
                                        ?>
                                            <tr>
                                                <td class="center"><?php echo $cnt; ?>.</td>
                                                <td><?php echo $row['dentName']; ?></td>
                                                <td><?php echo $row['appointmentDate']; ?></td>
                                                <td><?php echo $row['appointmentTime']; ?></td>
                                                <td>
                                                    <?php
                                                    if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) {
                                                        echo "Active";
                                                    }
                                                    if (($row['userStatus'] == 0) && ($row['dentistStatus'] == 1)) {
                                                        echo "Cancel by Patient";
                                                    }
                                                    if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 0)) {
                                                        echo "Cancel by You";
                                                    }
                                                    ?>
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
                                            <form role="form" name="book" method="post" enctype="multipart/form-data">
                                                <div class="form-group">
                                                    <label for="fess">Branch</label>
                                                    <input type="text" class="form-control" readonly="readonly" value="<?php echo htmlentities($_SESSION['branch']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="fess">Appointment Fee</label>
                                                    <input type="text" class="form-control" readonly="readonly" value="<?php echo htmlentities($_SESSION['fees']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="fess">Appointment Date</label>
                                                    <input type="text" class="form-control" readonly="readonly" value="<?php echo htmlentities($_SESSION['appdate']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="Appointmenttime">Appointment Time</label>
                                                    <input class="form-control" name="apptime" id="timepicker1" required="required">
                                                </div>
                                                <div class="form-group">
                                                    <label for="payment-method">Payment Method</label>
                                                    <select name="payment_method" id="payment-method" class="form-control" required>
                                                        <option value="">--Select Payment Method--</option>
                                                        <option value="Gcash">Gcash</option>
                                                        <option value="Maya">Maya</option>
                                                        <option value="Bank">Bank</option>
                                                    </select>
                                                </div>
                                                <div class="form-group" id="qr-code-section" style="display: none;">
                                                    <label for="qr-code">Scan QR Code</label>
                                                    <img id="qr-code" src="" alt="QR Code" class="img-responsive" style="max-width: 300px;">
                                                </div>
                                                <div class="form-group">
                                                    <label for="payment-proof">Upload Payment Proof</label>
                                                    <input type="file" class="form-control" name="payment_receipt" id="receipt" required>
                                                </div>
                                                <button type="submit" name="submit" class="btn btn-o btn-primary">Confirm Appointment</button>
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
        document.getElementById('payment-method').addEventListener('change', function () {
            const qrCodeSection = document.getElementById('qr-code-section');
            const qrCodeImage = document.getElementById('qr-code');

            // Define QR code images for each payment method
            const qrCodes = {
                Gcash: 'images/pay-qr/gcash.jpg',
                Maya: 'images/pay-qr/maya.jpg',
                Bank: 'images/pay-qr/bank-transfer.jpg'
            };

            const selectedMethod = this.value;

            if (qrCodes[selectedMethod]) {
                qrCodeImage.src = qrCodes[selectedMethod];
                qrCodeSection.style.display = 'block';
            } else {
                qrCodeSection.style.display = 'none';
            }
        });
    </script>
    <script>
        jQuery(document).ready(function() {
            Main.init();
            FormElements.init();
        });

        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            startDate: 'today'
        });

        $('#timepicker1').timepicker();
    </script>
</body>
</html>