<?php
session_start();
// error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Initialize leave dates
$leave_dates = [];

// When dentist is selected via GET
if (isset($_GET['dentistid']) && $_GET['dentistid'] != '') {
    $doctor_id = $_GET['dentistid'];
    $query = mysqli_query($con, "SELECT from_date, to_date FROM leave_dates WHERE doctor_id = '$doctor_id'");
    
    while ($row = mysqli_fetch_assoc($query)) {
        $from = strtotime($row['from_date']);
        $to = strtotime($row['to_date']);

        // Push all dates in the range to $leave_dates
        for ($i = $from; $i <= $to; $i = strtotime('+1 day', $i)) {
            $leave_dates[] = date('Y-m-d', $i);
        }
    }
}

$leave_dates = array_unique($leave_dates);
$disabled_dates = json_encode($leave_dates);

// When the form is submitted
if (isset($_POST['submit'])) {

    // Get values from the form
    $branch    = $_POST['branch'];
    $purpose   = $_POST['purpose'];
    $dentistid = $_POST['dentistid'];
    $fees      = $_POST['fees'];
    $appdate   = $_POST['appdate'];

    // Store values in the session
    $_SESSION['branch']    = $branch;
    $_SESSION['purpose']   = $purpose;
    $_SESSION['dentistid'] = $dentistid;
    $_SESSION['fees']      = $fees;
    $_SESSION['appdate']   = $appdate;

    // Redirect to the schedule appointment page
    header("Location: schedule-appointment.php");
    exit; 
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
    
    <!-- Include jQuery, Bootstrap, and Bootstrap Datepicker CSS/JS -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet" href="vendor/bootstrap-datepicker/bootstrap-datepicker3.min.css">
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
                                <div class="row margin-top-30">
                                    <div class="col-lg-8 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Schedule Appointment</h5>
                                            </div>
                                            <div class="panel-body">
                                                <p style="color:red;">
                                                    <?php echo htmlentities($_SESSION['msg1']); ?>
                                                    <?php echo htmlentities($_SESSION['msg1'] = ""); ?>
                                                </p>
                                                <form role="form" name="book" method="POST">
                                                    <div class="form-group">
                                                        <label for="ClinicBranch">Clinic Branch</label>
                                                        <select name="branch" class="form-control" onChange="getbranch(this.value);" required="required">
                                                        <option value="">Select Branch</option>
                                                        <?php
                                                        $selectedBranch = $_GET['branch'] ?? '';
                                                        $ret = mysqli_query($con, "SELECT * FROM clinicbranch");
                                                        while ($row = mysqli_fetch_array($ret)) {
                                                            $selected = ($selectedBranch == $row['branchName']) ? 'selected' : '';
                                                            echo "<option value='{$row['branchName']}' $selected>{$row['branchName']}</option>";
                                                        }
                                                        ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="Dentist">Dentists</label>
                                                        <select name="dentistid" class="form-control" id="dentistname" onchange="getfee(this.value); reloadWithDentist(this.value);" required>
                                                            <option value="">Choose Your Dentist</option>
                                                            <?php
                                                            $dentistQuery = mysqli_query($con, "SELECT id, dentName FROM dentists");
                                                            while ($dent = mysqli_fetch_assoc($dentistQuery)) {
                                                                $selected = (isset($_GET['dentistid']) && $_GET['dentistid'] == $dent['id']) ? 'selected' : '';
                                                                echo "<option value='{$dent['id']}' $selected>{$dent['dentName']}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="consultancyfees">Appointment Fees</label>
                                                        <select name="fees" class="form-control" id="fees" readonly="readonly"></select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="AppointmentPurpose">Appointment Purpose</label>
                                                        <select name="purpose" class="form-control" required="required">
                                                            <option value="">Select Purpose</option>
                                                            <?php 
                                                            $query = mysqli_query($con, "SELECT services FROM clinicservices");
                                                            while ($row = mysqli_fetch_array($query)) { ?>
                                                                <option value="<?php echo htmlentities($row['services']); ?>">
                                                                    <?php echo htmlentities($row['services']); ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Date</label>
                                                        <!-- Changed the input to use the appointment_datepicker id -->
                                                        <input type="text" name="appdate" class="form-control datepicker" id="datepicker" required readonly autocomplete="off">
                                                    </div>
                                                    <button type="submit" name="submit" class="btn btn-o btn-primary">Create Appointment</button>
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

    <!-- Additional scripts -->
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
    <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/form-elements.js"></script>

    <script>
    // Reload page with dentist ID in query string
    function reloadWithDentist(dentistId) {
    const branch = document.querySelector('[name="branch"]').value;
    const params = new URLSearchParams(window.location.search);
    params.set('dentistid', dentistId);
    params.set('branch', branch); // preserve selected branch
    window.location.href = window.location.pathname + '?' + params.toString();
}


    $(document).ready(function () {
        const disabledDates = <?php echo $disabled_dates; ?>;
        const disabledSet = new Set(disabledDates); // faster lookups
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        $('#datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            startDate: today,
            beforeShowDay: function (date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const d = `${year}-${month}-${day}`;

                // Highlight disabled leave dates
                if (disabledSet.has(d)) {
                    return {
                        enabled: false,
                        classes: 'disabled-date',
                        tooltip: 'Doctor unavailable'
                    };
                }

                // Prevent selection of past dates
                if (date < today) {
                    return {
                        enabled: false,
                        classes: 'disabled-date',
                        tooltip: 'Date has passed'
                    };
                }

                return { enabled: true };
            }
        });

        // Prevent selecting disabled dates manually
        $('#datepicker').on('change', function () {
            const val = $(this).val();
            if (disabledSet.has(val)) {
                alert('This date is unavailable.');
                $(this).val('');
            }
        });
    });

    const dentistId = new URLSearchParams(window.location.search).get('dentistid');
    if (dentistId) {
        getfee(dentistId); // auto-load fee if dentist already selected
    }

    function getbranch(val) {
        $.ajax({
            type: "POST",
            url: "get_dentist.php",
            data: 'branchId=' + val,
            success: function (data) {
                $("#dentistname").html(data);
            }
        });
    }

    function getfee(val) {
        $.ajax({
            type: "POST",
            url: "get_dentist.php",
            data: 'dentist=' + val,
            success: function (data) {
                $("#fees").html(data);
            }
        });
    }
</script>
</body>
</html>
