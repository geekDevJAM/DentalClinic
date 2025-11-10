<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$id = intval($_GET['id']); // Get value from the URL parameter

if (isset($_POST['submit'])) {
    $branchname = $_POST['branchname'];
    $branchaddress = $_POST['branchaddress'];

    // Update the clinic branch
    $sql = mysqli_query($con, "UPDATE clinicbranch SET branchName='$branchname', branchAdd='$branchaddress' WHERE id='$id'");

    // Check if the query was successful
    if ($sql) {
        $_SESSION['msg'] = "Clinic Branch updated successfully!";
        header("Location: clinic-branch.php"); // Redirect to clinic-branch.php after successful update
        exit();
    } else {
        $_SESSION['msg'] = "Error: Unable to update the clinic branch. Please try again later.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admin | Edit Clinic Branch</title>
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
                                <h1 class="mainTitle">Admin | Edit Clinic Branch</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li>
                                    <span>Admin</span>
                                </li>
                                <li class="active">
                                    <span>Edit Clinic Branch</span>
                                </li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->

                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row margin-top-30">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Edit Clinic Branch</h5>
                                            </div>
                                            <div class="panel-body">
                                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?>
                                                    <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>
                                                <form role="form" name="dcotorspcl" method="post">
                                                    <div class="form-group">
                                                        <label for="branchName">
                                                            Edit Branch Name
                                                        </label>
                                                        <?php
                                                        $sql = mysqli_query($con, "SELECT * FROM clinicbranch WHERE id='$id'");
                                                        while ($row = mysqli_fetch_array($sql)) {
                                                        ?>
                                                            <input type="text" name="branchname" class="form-control" value="<?php echo $row['branchName']; ?>">
                                                        <?php } ?>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="branchAddress">
                                                            Edit Branch Address
                                                        </label>
                                                        <?php
                                                        $sql = mysqli_query($con, "SELECT * FROM clinicbranch WHERE id='$id'");
                                                        while ($row = mysqli_fetch_array($sql)) {
                                                        ?>
                                                            <input type="text" name="branchaddress" class="form-control" value="<?php echo $row['branchAdd']; ?>">
                                                        <?php } ?>
                                                    </div>

                                                    <button type="submit" name="submit" class="btn btn-o btn-primary">
                                                        Update
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12">
                                <div class="panel panel-white">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end: BASIC EXAMPLE -->
                </div>
            </div>
        </div>

        <?php include('include/footer.php'); ?>
        <!-- end: FOOTER -->

        <?php include('include/setting.php'); ?>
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
        jQuery(document).ready(function () {
            Main.init();
            FormElements.init();
        });
    </script>
</body>

</html>
