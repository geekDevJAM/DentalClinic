<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

if (isset($_GET['cancel'])) {
    mysqli_query($con, "UPDATE appointment SET dentistStatus='0' WHERE id='" . $_GET['id'] . "'");
    $_SESSION['msg'] = "Appointment Canceled !!";
}

// Initialize date filter
$dateFilter = "";
if (isset($_POST['filter_date']) && !empty($_POST['filter_date'])) {
    $dateFilter = $_POST['filter_date'];
    $dateQuery = "AND cancelled.appointmentDate = '$dateFilter'";
} else {
    $dateQuery = "";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['appointmentId'])) {
    $appointmentId = intval($_POST['appointmentId']); // Sanitize input

    // Update userNotif to 0
    $query = "UPDATE cancelled SET dentistNotif = 0 WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $appointmentId);
    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error";
    }
    $stmt->close();
    exit; // Stop further execution to return response
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dentist | Cancelled Appointments</title>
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
                                <h1 class="mainTitle">Dentist | Cancelled Appointments</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Dentist</span></li>
                                <li class="active"><span>Cancelled Appointments</span></li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?>
                                <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>

                                <!-- Filter Form -->
                                <form method="POST" action="">
                                    <label for="filter_date">Select Date to Filter:</label>
                                    <input type="date" name="filter_date" id="filter_date" value="<?php echo $dateFilter; ?>">
                                    <button type="submit">Filter</button>
                                </form>

                                <table class="table table-hover" id="sample-table-1">
                                    <thead>
                                        <tr>
                                            <th class="center">#</th>
                                            <th class="hidden-xs">Patient Name</th>
                                            <th>Purpose</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Cancellation Date</th>
                                            <th>Reason</th>
                                            <th>Fee</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
    $query = "SELECT cancelled.* , users.fullName AS fname
              FROM cancelled 
              JOIN users ON users.id = cancelled.userId 
              WHERE cancelled.dentistId='" . $_SESSION['id'] . "' 
              $dateQuery
              ORDER BY STR_TO_DATE(cancelled.appointmentDate, '%Y-%m-%d') DESC, 
                       STR_TO_DATE(cancelled.appointmentTime, '%h:%i %p') ASC";

    $sql = mysqli_query($con, $query);
    $cnt = 1;
    while ($row = mysqli_fetch_array($sql)) {
        $rowClass = ($row['dentistNotif'] == 1) ? 'unread' : ''; // Bold if unread
    ?>
        <tr class="<?php echo $rowClass; ?>" data-id="<?php echo $row['id']; ?>">
            <td class="center"><?php echo $cnt; ?>.</td>
            <td class="hidden-xs"><?php echo $row['fname']; ?></td>
            <td><?php echo $row['purpose']; ?></td>
            <td><?php echo $row['appointmentDate']; ?></td>
            <td><?php echo $row['appointmentTime']; ?></td>
            <td><?php echo $row['postingDate']; ?></td>
            <td><?php echo $row['reason']; ?></td>
            <td><?php echo $row['appointmentFees']; ?></td>

        </tr>
    <?php
        $cnt++;
    }
    ?>
                                        
                                    </tbody>
                                </table>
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
    <script src="assets/js/notification.js"></script>
   

    <script>
    function markAsRead(appointmentId, row) {
        // Send AJAX request to update userNotif = 0
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "", true); // Sends request to the same PHP script
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                if (xhr.responseText.trim() === "Success") {
                    row.classList.remove("unread"); // Remove bold effect
                }
            }
        };
        xhr.send("appointmentId=" + appointmentId);
    }
    </script>
<!-- <script src="assets/js/notification.js"></script> -->
    <style>
    /* Apply bold style for unread (userNotif = 1) rows */
    .unread {
        font-weight: bold;
    }
    </style>
</body>
</html>