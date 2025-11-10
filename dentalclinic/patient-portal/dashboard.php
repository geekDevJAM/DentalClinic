<?php
session_start();
//error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$parentEmail = $_SESSION['login']; // Parent's email stored in session

// Get parent user ID using the email
$query = mysqli_query($con, "SELECT id FROM users WHERE email = '$parentEmail'");
$parentData = mysqli_fetch_assoc($query);
$parentId = $parentData['id']; // Parent's user ID

// Query to count the number of appointments for the child of logged-in user
$sql = "SELECT COUNT(*) AS famAptCount 
        FROM appointment 
        JOIN parent_child_link pcl ON pcl.child_user_id = appointment.userId 
        WHERE pcl.parent_user_id = '$parentId'";
            
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$famAptCount = $row['famAptCount'];

// Query to count the number of pending appointments for the child of logged-in user
$sql = "SELECT COUNT(*) AS famPndgAptCount 
        FROM newappointment 
        JOIN parent_child_link pcl ON pcl.child_user_id = newappointment.userId 
        WHERE pcl.parent_user_id = '$parentId'";
            
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$famPndgAptCount = $row['famPndgAptCount'];

// Query to count the number of pending appointments for the logged-in user
$sqlPending = "SELECT COUNT(*) AS pendingCount 
               FROM newappointment 
               WHERE newappointment.userId = '$parentId'";

$resultPending = mysqli_query($con, $sqlPending);
$rowPending = mysqli_fetch_assoc($resultPending);
$pendingCount = $rowPending['pendingCount'];

// Query to count the number of appointments for the logged-in user
$sqlAppointment = "SELECT COUNT(*) AS appointmentCount 
               FROM appointment 
               WHERE appointment.userId = '$parentId'";

$resultAppointment = mysqli_query($con, $sqlAppointment);
$rowPending = mysqli_fetch_assoc($resultAppointment);
$appointmentCount = $rowPending['appointmentCount'];

// Query to count the number of family members for the logged-in user
$sqlFamCount = "SELECT COUNT(*) AS famCount 
               FROM parent_child_link 
               WHERE parent_user_id = '$parentId'";

$resultFamCount = mysqli_query($con, $sqlFamCount);
$rowPending = mysqli_fetch_assoc($resultFamCount);
$famCount = $rowPending['famCount'];
?>

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Patient  | Dashboard</title>
		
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
						
				<!-- end: TOP NAVBAR -->
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">Patient | Dashboard</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Patient</span>
									</li>
									<li class="active">
										<span>Dashboard</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: BASIC EXAMPLE -->
							<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-paperclip fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle">My Appointments</h2>
											<p class="cl-effect-1">
												<a href="appointment.php">
													Appointments: <?php echo htmlentities($appointmentCount); ?>
												</a>
											</p>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-terminal fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle"> Create Appointment</h2>
											<p class="links cl-effect-1">
												<a href="create-appointment.php">
												Schedule Appointment
												</a>
											</p>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-check fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle"> Pending Appointment</h2>
											<p class="links cl-effect-1">
												<a href="new-appointment.php">
												Pending Appointments: <?php echo htmlentities($pendingCount); ?>
												</a>
											</p>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-users fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle">Family Members</h2>
											<p class="cl-effect-1">
												<a href="child-list.php">
													View Members: <?php echo htmlentities($famCount); ?>
												</a>
											</p>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-calendar fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle">Fam's Appointment</h2>
											<p class="links cl-effect-1">
												<a href="child-appointment.php">
													View Appointments: <?php echo htmlentities($famAptCount); ?>
												</a>
											</p>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-user-plus fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle">New Fam Member</h2>
											<p class="links cl-effect-1">
												<a href="add-child-account.php">
												Link Account
												</a>
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>	
					</div>
				</div>
			</div>
			<!-- start: FOOTER -->
	<?php include('include/footer.php');?>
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
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
	</body>
</html>

