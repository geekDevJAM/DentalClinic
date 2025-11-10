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

    // Update guardianNotif to 0
    $query = "UPDATE newappointment SET guardianNotif = 0 WHERE id = ?";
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
    <title>Patient | Child Appointment</title>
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
            <!-- end: TOP NAVBAR -->
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <!-- start: PAGE TITLE -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Patient | Child Appointment </h1>
                            </div>
                            <ol class="breadcrumb">
                                <li>
                                    <span>Patient</span>
                                </li>
                                <li class="active">
                                    <span>Child Appointment</span>
                                </li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->
                    <!-- start: BASIC EXAMPLE -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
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
                                            <th class="hidden-xs">Dentist Name </th>
                                            <th>Patient Name </th>
                                            <th>Purpose </th>
                                            <th>Appointment Time </th>
                                            <th>Appointment Date </th>
                                            <th>Current Status </th>
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $parentEmail = $_SESSION['login']; // Parent's email stored in session

                                            // Get parent user ID using the email
                                            $query = mysqli_query($con, "SELECT id FROM users WHERE email = '$parentEmail'");
                                            $parentData = mysqli_fetch_assoc($query);
                                            $parentId = $parentData['id']; // Parent's user ID
                                            
                                            // Fetch child's appointments using parent-child relationship
                                            $sqlQuery = "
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
                                                JOIN 
                                                    parent_child_link pcl ON pcl.child_user_id = newappointment.userId 
                                                WHERE 
                                                    pcl.parent_user_id = '$parentId'";

                                                // Check if date filter is applied
                                                if (!empty($dateFilter)) {
                                                    $sqlQuery .= " AND newappointment.appointmentDate = '$dateFilter'";
                                                }
                                                $sqlQuery .= "ORDER BY newappointment.id DESC";
                                            
                                            // Execute query
                                            $sql = mysqli_query($con, $sqlQuery);
                                            
                                                                                        
                                            $cnt = 1;
                                            while ($row = mysqli_fetch_array($sql)) {
                                                $rowClass = ($row['guardianNotif'] == 1) ? 'unread' : '';
                                            ?>
                                            <tr class="<?php echo $rowClass; ?>" onclick="markAsRead(<?php echo $row['id']; ?>, this)">
                                                <td class="center"><?php echo $cnt; ?>.</td>
                                                <td class="hidden-xs"><?php echo $row['dentname']; ?></td>
                                                <td class="hidden-xs"><?php echo $row['pname']; ?></td>
                                                <td><?php echo $row['purpose']; ?></td>
                                                <td><?php echo $row['appointmentTime']; ?></td>
                                                <td><?php echo $row['appointmentDate']; ?></td>
                                                <td>
                                                    <?php if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) {
                                                        echo "For Verification";
                                                    }
                                                    if (($row['userStatus'] == 0) && ($row['dentistStatus'] == 1)) {
                                                        echo "Cancel by Patient";
                                                    }

                                                    if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 0)) {
                                                        echo "Cancel by Dentist";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="visible-md visible-lg hidden-sm hidden-xs">
                                                        <?php if (($row['userStatus'] == 1) && ($row['dentistStatus'] == 1)) { ?>
                                                            <a href="view-child-appointment.php?viewid=<?php echo $row['id']; ?>"><i class="fa fa-eye"></i></a>
                                                            
                                                        <?php } else {
                                                            echo "Appointment Verified";
                                                        } ?>
                                                    </div>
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
                    <!-- end: BASIC EXAMPLE -->
                    <!-- end: SELECT BOXES -->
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
    <script>
    function markAsRead(appointmentId, row) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", window.location.href, true); // Send request to the same page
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
