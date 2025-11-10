<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();

$doctor_id = $_SESSION['id']; // Assuming doctor is logged in

// Handle form submission
if (isset($_POST['disable_date'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = trim($_POST['reason']);

    if (!$from_date || !$to_date || !$reason) {
        $_SESSION['msg'] = "All fields are required.";
    } else {
        // Fetch dentist name
        $dentist_query = mysqli_query($con, "SELECT dentName FROM dentists WHERE id='$doctor_id'");
        if (!$dentist_query) {
            die("Error fetching dentist data: " . mysqli_error($con));
        }
        
        $dentist_row = mysqli_fetch_assoc($dentist_query);
        $dentName = $dentist_row['dentName'];

        // Create DatePeriod
        $start = new DateTime($from_date);
        $end = new DateTime($to_date);
        $end->modify('+1 day'); // Include the last date
        $interval = new DateInterval('P1D');
        $date_range = new DatePeriod($start, $interval, $end);

        $inserted = 0;
        $skipped = 0;

        foreach ($date_range as $date) {
            $formattedDate = $date->format("Y-m-d");

            // Check if the date already exists
            $check = mysqli_query($con, "SELECT id FROM leave_dates WHERE doctor_id='$doctor_id' AND from_date <= '$formattedDate' AND to_date >= '$formattedDate'");
            if (!$check) {
                die("Error checking existing dates: " . mysqli_error($con));
            }

            if (mysqli_num_rows($check) == 0) {
                // Insert into the database with the new columns
                $insert = mysqli_query($con, "INSERT INTO leave_dates (doctor_id, dentName, from_date, to_date, reason, created_at) 
                    VALUES ('$doctor_id', '$dentName', '$from_date', '$to_date', '$reason', NOW())");

                if ($insert) {
                    $inserted++;
                } else {
                    $_SESSION['msg'] = "Error inserting data: " . mysqli_error($con);
                    error_log("Insert failed: " . mysqli_error($con));  // Log the error for debugging
                }
            } else {
                $skipped++;
            }
        }

        $_SESSION['msg'] = "✅ Disabled $inserted date(s). ⚠️ Skipped $skipped already existing.";
    }
}

// Handle search input (prevent SQL injection)
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Pagination Setup
$limit = 10; // Number of entries per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch available leave dates and other necessary information
$query = "SELECT from_date, to_date, reason, created_at FROM leave_dates WHERE doctor_id=? ORDER BY from_date ASC";

$stmt = $con->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

// Disable past dates and already selected dates
$disabled_dates = [];
while ($row = $result->fetch_assoc()) {
    $start_date = $row['from_date'];
    $end_date = $row['to_date'];
    $disabled_dates[] = ['start' => $start_date, 'end' => $end_date];
}

// Fetch current date for comparison (to disable past dates)
$current_date = date("Y-m-d");

// Count total records for pagination
$count_query = "SELECT COUNT(*) FROM leave_dates WHERE doctor_id=?";
if (!empty($search)) {
    $count_query .= " AND (from_date LIKE ? OR reason LIKE ?)";
}

$stmt = $con->prepare($count_query);
if (!empty($search)) {
    $stmt->bind_param("iss", $doctor_id, $searchParam, $searchParam);
} else {
    $stmt->bind_param("i", $doctor_id);
}

$stmt->execute();
$stmt->bind_result($total_records);
$stmt->fetch();
$stmt->close();

$total_pages = ceil($total_records / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dentist | Manage Unavailable Dates</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet" href="vendor/bootstrap-datepicker/bootstrap-datepicker3.min.css">
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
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
    <link rel="stylesheet" href="assets/css/main.css">
   
    <script>
        $(document).ready(function () {
            // Disable past dates and already selected dates
            const disabledDates = <?php echo json_encode($disabled_dates); ?>;
            const currentDate = '<?php echo $current_date; ?>';
            
            $('#from_date, #to_date').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true,
                startDate: currentDate,
                beforeShowDay: function(date) {
                    for (let i = 0; i < disabledDates.length; i++) {
                        let start = new Date(disabledDates[i].start);
                        let end = new Date(disabledDates[i].end);

                        // Normalize time to midnight for accurate comparison
                        start.setHours(0, 0, 0, 0);
                        end.setHours(0, 0, 0, 0);
                        date.setHours(0, 0, 0, 0);

                        if (date >= start && date <= end) {
                            return {
                                enabled: false,
                                classes: 'disabled-date',
                                tooltip: 'This date is unavailable.'
                            };
                        }
                    }

                    return true; // Allow the date
                }
            });
        });
    </script>

</head>

<style>
    .disabled-date {
        background-color: #f8d7da !important;
        color: #721c24 !important;
        cursor: not-allowed !important;
    }
</style>

<body>
<div id="app">
        <?php include('include/header.php'); ?>
        <div class="app-content">
            <?php include('include/sidebar.php'); ?>
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <h2>Manage Unavailable Dates</h2>
                    <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); $_SESSION['msg'] = ""; ?></p>
            
                    <!-- Form for Disabling Dates -->
                    <form method="post" onsubmit="return confirmSubmission();" autocomplete="off">
                        <label>From Date:</label>
                        <input type="text" name="from_date" id="from_date" class="form-control" required readonly>

                        <label>To Date:</label>
                        <input type="text" name="to_date" id="to_date" class="form-control" required readonly>

                        <label>Reason:</label>
                        <input type="text" name="reason" class="form-control" required>

                        <br>
                        <button type="submit" name="disable_date" class="btn btn-danger">Disable Date(s)</button>
                    </form>
                    <br>
                     <!-- Search Bar -->
                    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search reason or date...">
                    <h3>Unavailable Dates</h3>
                    <table class="table table-bordered mt-3">
                        <tr>
                            <th>Date Range</th>
                            <th>Reason</th>
                            <th>Created At</th>
                        </tr>
                        <?php
                        // Reset query to fetch all leave dates
                        $query = "SELECT from_date, to_date, reason, created_at FROM leave_dates WHERE doctor_id=? ORDER BY from_date ASC";
                        $stmt = $con->prepare($query);
                        $stmt->bind_param("i", $doctor_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlentities($row['from_date']) . " to " . htmlentities($row['to_date']) . "</td>";
                            echo "<td>" . htmlentities($row['reason']) . "</td>";
                            echo "<td>" . htmlentities($row['created_at']) . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </table>
                </div>
            </div> 
        </div>   
        <?php include('include/footer.php'); ?>  
    </div>

    <script>
        function confirmSubmission() {
        return confirm("Are you sure you want to schedule this appointment?");
    }
    document.getElementById('searchInput').addEventListener('keyup', function () {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll('#leaveTable tbody tr');

        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    });
    </script>

    <!-- JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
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
    <script src="assets/js/form-elements.js"></script>

</body>
</html>
