<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$dateFilter = "";
if (isset($_POST['filter_date'])) {
    $dateFilter = $_POST['filter_date'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['appointmentId'])) {
    $appointmentId = intval($_POST['appointmentId']); // Sanitize input

    // Update userNotif to 0
    $query = "UPDATE cancelled SET userNotif = 0 WHERE id = ?";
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
    <title>Patient | Cancelled Appointments</title>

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
                    <!-- Start: Page Title -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Patient | Cancelled Appointments</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Patient</span></li>
                                <li class="active"><span>Cancelled Appointments</span></li>
                            </ol>
                        </div>
                    </section>
                    <!-- End: Page Title -->

                    <!-- Start: Basic Example -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <!-- Filter Form -->
                                <form method="POST" action="">
                                    <label for="filter_date">Select Date to Filter:</label>
                                    <input type="date" name="filter_date" id="filter_date" value="<?php echo $dateFilter; ?>">
                                    <button type="submit">Filter</button>
                                </form>
                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?>
                                <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>	

                                <table class="table table-hover" id="sample-table-1">
                                    <thead>
                                        <tr>
                                            <th class="center">#</th>
                                            <th>Clinic Branch</th>
                                            <th class="hidden-xs">Dentist Name </th>
                                            <th>Purpose </th>
                                            <th>Fee </th>
                                            <th>Appointment Date </th>
                                            <th>Appointment Time </th>
                                            <th>Reason </th>
                                            <th>Cancellation Date </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sqlQuery = "
                                        SELECT 
                                            dentists.dentName AS dentName, 
                                            cancelled.* 
                                        FROM 
                                            cancelled 
                                        JOIN 
                                            dentists ON dentists.id = cancelled.dentistId 
                                        WHERE 
                                            cancelled.userId = '" . $_SESSION['id'] . "'";
                                        // Check if date filter is applied
                                        if (!empty($dateFilter)) {
                                            $sqlQuery .= " AND cancelled.appointmentDate = '$dateFilter'";
                                        }
                                        
                                        // Add ORDER BY clause
                                        $sqlQuery .= " ORDER BY cancelled.id DESC";
                                        
                                        // Execute query
                                        $sql = mysqli_query($con, $sqlQuery);
                                        
                                        $cnt = 1;
                                        while ($row = mysqli_fetch_array($sql)) {
                                            $rowClass = ($row['userNotif'] == 1) ? 'unread' : '';
                                        ?>
                                            <tr class="<?php echo $rowClass; ?>" onclick="markAsRead(<?php echo $row['id']; ?>, this)">
                                                <td class="center"><?php echo $cnt; ?>.</td>
                                                <td><?php echo $row['branch']; ?></td>
                                                <td class="hidden-xs"><?php echo $row['dentName']; ?></td>
                                                <td><?php echo $row['purpose']; ?></td>
                                                <td><?php echo $row['appointmentFees']; ?></td> 
                                                <td><?php echo $row['appointmentDate']; ?></td>
                                                <td><?php echo $row['appointmentTime']; ?></td>
                                                <td><?php echo $row['reason']; ?></td>
                                                <td><?php echo $row['postingDate']; ?></td>
                                            </tr>
                                        <?php 
                                            $cnt++;
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End: Basic Example -->
                </div>
            </div>
        </div>

        <!-- Start: Footer -->
        <?php include('include/footer.php'); ?>
        <!-- End: Footer -->
    </div>

    <!-- Start: Main JavaScripts -->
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
        jQuery(document).ready(function () {
            Main.init();
            FormElements.init();
        });
    </script>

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

    <style>
    /* Apply bold style for unread (userNotif = 1) rows */
    .unread {
        font-weight: bold;
    }
    </style>
</body>
</html>
