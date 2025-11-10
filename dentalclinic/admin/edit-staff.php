<?php
session_start();
error_reporting(E_ALL); // Enable all errors and warnings for debugging
ini_set('display_errors', 1); // Display errors in the browser for debugging

include('include/config.php');
include('include/checklogin.php');
check_login();

// Get staff ID from the URL
$did = intval($_GET['id']);

if (isset($_POST['submit'])) {
    $deploybranch = $_POST['deploymentbranch'];

    // Prepare the SQL update query
    $sql = "UPDATE staffs SET branchDeployment='$deploybranch' WHERE id='$did'";

    // Execute the query and handle success or failure
    if (mysqli_query($con, $sql)) {
        $msg = "Staff Details updated Successfully";
        // Redirect to manage-staffs.php if update is successful
        header('Location: manage-staffs.php');
        exit;
    } else {
        // If the query fails, show an error message
        $msg = "Error updating record: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Admin | Edit Staff Details</title>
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
                                    <h1 class="mainTitle">Admin | Edit Staff Details</h1>
                                </div>
                                <ol class="breadcrumb">
                                    <li><span>Admin</span></li>
                                    <li class="active"><span>Edit Staff Details</span></li>
                                </ol>
                            </div>
                        </section>

                        <div class="container-fluid container-fullw bg-white">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 style="color: green; font-size:18px;">
                                        <?php if ($msg) { echo htmlentities($msg); } ?>
                                    </h5>
                                    <div class="row margin-top-30">
                                        <div class="col-lg-8 col-md-12">
                                            <div class="panel panel-white">
                                                <div class="panel-heading">
                                                    <h5 class="panel-title">Edit Staff Info</h5>
                                                </div>
                                                <div class="panel-body">
                                                    <?php 
                                                    $sql = mysqli_query($con, "SELECT * FROM staffs WHERE id='$did'");
                                                    while ($data = mysqli_fetch_array($sql)) { 
                                                    ?>
                                                    <h4><?php echo htmlentities($data['staffName']); ?>'s Profile</h4>
                                                    <p><b>Staff ID: </b><?php echo htmlentities($data['id']); ?></p>
                                                    <p><b>Profile Reg. Date: </b><?php echo htmlentities($data['creationDate']); ?></p>
                                                    <?php if ($data['updationDate']) { ?>
                                                        <p><b>Profile Last Updation Date: </b><?php echo htmlentities($data['updationDate']); ?></p>
                                                    <?php } ?>
                                                    <hr />
                                                    
                                                    <form role="form" name="adddoc" method="post" onSubmit="return valid();">
                                                        <div class="form-group">
                                                            <label for="Deploymentbranch">Branch Deployment</label>
                                                            <select name="deploymentbranch" class="form-control" required="required">
                                                                <option value="<?php echo htmlentities($data['branchDeployment']); ?>">
                                                                    <?php echo htmlentities($data['branchDeployment']); ?>
                                                                </option>
                                                                <?php 
                                                                $ret = mysqli_query($con, "SELECT * FROM clinicbranch");
                                                                while ($row = mysqli_fetch_array($ret)) { 
                                                                ?>
                                                                    <option value="<?php echo htmlentities($row['branchName']); ?>">
                                                                        <?php echo htmlentities($row['branchName']); ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="staffname">Staff Name</label>
                                                            <input type="text" name="staffname" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['staffName']); ?>" >
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="address">Staff Address</label>
                                                            <input name="clinicaddress" class="form-control" readonly="readonly" value ="<?php echo htmlentities($data['staffAdd']); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="fess">Staff Contact no</label>
                                                            <input type="text" name="staffcontact" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['staffContact']); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="email">Staff Email</label>
                                                            <input type="email" name="staffemail" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['staffEmail']); ?>">
                                                        </div> 
                                                    <?php } ?>

                                                    <button type="submit" name="submit" class="btn btn-o btn-primary">Update</button>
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
            </div>
            
            <?php include('include/footer.php'); ?>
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
            jQuery(document).ready(function() {
                Main.init();
                FormElements.init();
            });
        </script>
    </body>
</html>
