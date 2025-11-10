<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Fetch current schedule settings
$day_schedule = $morning_schedule = $afternoon_schedule = [];
$query = "SELECT meta_field, meta_value FROM schedule_settings";
$result = mysqli_query($con, $query);

while ($row = mysqli_fetch_assoc($result)) {
    if ($row['meta_field'] == 'day_schedule') {
        $day_schedule = explode(',', $row['meta_value']); // Convert to array
    } elseif ($row['meta_field'] == 'morning_schedule') {
        $morning_schedule = explode('-', $row['meta_value']); // Convert to array
    } elseif ($row['meta_field'] == 'afternoon_schedule') {
        $afternoon_schedule = explode('-', $row['meta_value']); // Convert to array
    }
}

// Function to check if a day is in the selected schedule
function isChecked($day, $schedule) {
    return in_array($day, $schedule) ? 'checked' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admin | Schedule Settings</title>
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
    <style>
        .card-header {
            font-size: 1.1rem;
        }

        .form-check-label {
            font-size: 0.95rem;
            color: #555;
        }

        input[type="time"] {
            height: 38px;
            padding: 5px;
        }
    </style>
</head>

<body>
    <div id="app">
        <?php include('include/sidebar.php'); ?>
        <div class="app-content">
            <?php include('include/header.php'); ?>
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <!-- Content Header -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Admin | Clinic Hours</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>Clinic Hours</span></li>
                            </ol>
                        </div>
                    </section>

                    <!-- Main Content -->
                    <div class="container-fluid container-fullw bg-white">
                        <form role="form" id="schedule_settings_form" class="p-3">
                            <div id="msg" class="form-group">
                                <div class="row g-3">
                                    <!-- Weekly Schedule -->
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="weeklysched">Weekly Schedule</label>
                                            <?php 
                                            $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                                            foreach ($days as $index => $day): ?>
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="day_<?php echo $index ?>" name="day_schedule[]" value="<?php echo $day ?>" <?php echo isChecked($day, $day_schedule); ?>>
                                                    <label class="form-check-label" for="day_<?php echo $index ?>"><?php echo $day ?></label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <!-- Time Schedule -->
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="dailysched">Morning Time Schedule</label>
                                            <div class="d-flex gap-2">
                                                <input type="time" class="form-control" name="morning_schedule[]" value="<?php echo isset($morning_schedule[0]) ? $morning_schedule[0] : ''; ?>" required>
                                                <span class="align-self-center">--</span>
                                                <input type="time" class="form-control" name="morning_schedule[]" value="<?php echo isset($morning_schedule[1]) ? $morning_schedule[1] : ''; ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="dailysched">Afternoon Time Schedule</label>
                                            <div class="d-flex gap-2">
                                                <input type="time" class="form-control" name="afternoon_schedule[]" value="<?php echo isset($afternoon_schedule[0]) ? $afternoon_schedule[0] : ''; ?>" required>
                                                <span class="align-self-center">--</span>
                                                <input type="time" class="form-control" name="afternoon_schedule[]" value="<?php echo isset($afternoon_schedule[1]) ? $afternoon_schedule[1] : ''; ?>" required>
                                            </div>
                                        </div>            
                                    </div>
                                </div>
                                <button class="btn btn-o btn-primary" form="schedule_settings_form">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php include('include/footer.php'); ?>
    </div>

    <!-- Main Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script>
        $(function() {
            $('#schedule_settings_form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: 'save_schedule_settings.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        alert('Schedule updated successfully!');
                        location.reload();
                    },
                    error: function() {
                        alert('An error occurred. Please try again.');
                    }
                });
            });
        });
    </script>
</body>

</html>
