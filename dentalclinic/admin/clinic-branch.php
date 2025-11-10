<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

if(isset($_POST['submit'])) {
    $branchName = $_POST['branchname'];
    $branchAddress = $_POST['branchaddress'];

    $sql = mysqli_query($con, "INSERT INTO clinicbranch(branchName, branchAdd) VALUES('$branchName', '$branchAddress')");

    $_SESSION['msg'] = "Clinic Branch added successfully !!";
}

if(isset($_GET['del'])) {
    mysqli_query($con,"DELETE FROM clinicbranch WHERE id = '".$_GET['id']."'");
    $_SESSION['msg'] = "Clinic Branch Data Archived !!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Clinic Branch</title>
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
        <?php include('include/sidebar.php');?>
        <div class="app-content">
            <?php include('include/header.php');?>

            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Admin | Add Clinic Branch</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>Add Clinic Branch</span></li>
                            </ol>
                        </div>
                    </section>
                    
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row margin-top-30">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Clinic Branch</h5>
                                            </div>
                                            <div class="panel-body">
                                                <p style="color:red;"><?php echo htmlentities($_SESSION['msg']);?>
                                                <?php echo htmlentities($_SESSION['msg']="");?></p>
                                                <form role="form" name="dcotorspcl" method="post" >
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">
                                                            Clinic Branch
                                                        </label>
                                                        <input type="text" name="branchname" class="form-control" placeholder="Enter Branch Name">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="branchaddress">
                                                            Clinic Branch Address
                                                        </label>
                                                        <input type="text" name="branchaddress" class="form-control" placeholder="Enter Branch Address">
                                                    </div>
                                                    <button type="submit" name="submit" class="btn btn-o btn-primary">
                                                        Submit
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="over-title margin-bottom-15">Manage <span class="text-bold">Clinic Branch</span></h5>

                                    <table class="table table-hover" id="sample-table-1">
                                        <thead>
                                            <tr>
                                                <th class="center">#</th>
                                                <th>Branch Name</th>
												<th>No. of Staffs</th>
                                                <th>No. of Dentists</th>
												<th>No. of Appointments</th>
                                                <th>Branch Address</th>
                                                <th class="hidden-xs">Creation Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
<?php
$sql = mysqli_query($con, "
    SELECT b.*, 
           (SELECT COUNT(*) FROM staffs WHERE branchDeployment = b.branchName) AS numStaffs, 
           (SELECT COUNT(*) FROM dentists WHERE branchDeployment = b.branchName) AS numDentists,
		   (SELECT COUNT(*) FROM appointment WHERE branch = b.branchName) AS numAppointments 
    FROM clinicbranch b
");
$cnt = 1;
while($row = mysqli_fetch_array($sql)) {
?>
                                            <tr>
                                                <td class="center"><?php echo $cnt;?>.</td>
                                                <td class="hidden-xs"><?php echo $row['branchName'];?></td>
                                                <td><?php echo $row['numStaffs'];?></td>
                                                <td><?php echo $row['numDentists'];?></td>
												<td><?php echo $row['numAppointments'];?></td>
												<td><?php echo $row['branchAdd'];?></td>
                                                <td><?php echo $row['creationDate'];?></td>
                                                <td>
                                                    <div class="visible-md visible-lg hidden-sm hidden-xs">
                                                        <a href="edit-clinic-branch.php?id=<?php echo $row['id'];?>" class="btn btn-transparent btn-xs" tooltip-placement="top" tooltip="Edit"><i class="fa fa-pencil"></i></a>
                                                        <a href="clinic-branch.php?id=<?php echo $row['id']?>&del=delete" onClick="return confirm('Are you sure you want to delete?')" class="btn btn-transparent btn-xs tooltips" tooltip-placement="top" tooltip="Remove"><i class="fa fa-times fa fa-white"></i></a>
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
                    </div>
                </div>
            </div>

        </div>
        <?php include('include/footer.php');?>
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
