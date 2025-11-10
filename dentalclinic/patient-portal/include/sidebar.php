<?php
$parentEmail = $_SESSION['login']; // Parent's email stored in session

// Get parent user ID using the email
$query = mysqli_query($con, "SELECT id FROM users WHERE email = '$parentEmail'");
$parentData = mysqli_fetch_assoc($query);
$parentId = $parentData['id']; // Parent's user ID

// Query to count the number of appointments for the child of logged-in user
$sql = "SELECT COUNT(*) AS famAptCount 
        FROM appointment 
        JOIN parent_child_link pcl ON pcl.child_user_id = appointment.userId 
        WHERE pcl.parent_user_id = '$parentId'
        AND appointment.guardianNotif = 1";
            
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$famAptCount = $row['famAptCount'];

// Query to count the number of pending appointments for the child of logged-in user
$sqlfamPndg = "SELECT COUNT(*) AS famPndgAptCount 
        FROM newappointment 
        JOIN parent_child_link pcl ON pcl.child_user_id = newappointment.userId 
        WHERE pcl.parent_user_id = '$parentId'
        AND newappointment.guardianNotif = 1";

$result = mysqli_query($con, $sqlfamPndg);
$rowfamPndg = mysqli_fetch_assoc($result);
$famPndgAptCount = $rowfamPndg['famPndgAptCount'];

// Query to count the number of pending appointments for the logged-in user
$sqlPending = "SELECT COUNT(*) AS pendingCount 
               FROM newappointment 
               WHERE newappointment.userId = '$parentId'
               AND newappointment.userNotif = 1";

$resultPending = mysqli_query($con, $sqlPending);
$rowPending = mysqli_fetch_assoc($resultPending);
$pendingCount = $rowPending['pendingCount'];

// Query to count the number of appointments for the logged-in user
$sqlAppointment = "SELECT COUNT(*) AS appointmentCount 
               FROM appointment 
               WHERE appointment.userId = '$parentId'
               AND appointment.userNotif = 1";

$resultAppointment = mysqli_query($con, $sqlAppointment);
$rowAppointment = mysqli_fetch_assoc($resultAppointment);
$appointmentCount = $rowAppointment['appointmentCount'];

// Query to count the number of cancelled appointments for the logged-in user
$sqlCancelled = "SELECT COUNT(*) AS cancelledCount 
                 FROM cancelled 
                 WHERE cancelled.userId = '$parentId' 
                 AND cancelled.userNotif = 1"; // Added condition

$resultCancelled = mysqli_query($con, $sqlCancelled);
$rowCancelled = mysqli_fetch_assoc($resultCancelled);
$cancelledCount = $rowCancelled['cancelledCount'];

// Query to count the number of completed appointments for the logged-in user
$sqlCompleted = "SELECT COUNT(*) AS completedCount 
                 FROM completed 
                 WHERE completed.userId = '$parentId' 
                 AND completed.userNotif = 1"; // Added condition

$resultCompleted = mysqli_query($con, $sqlCompleted);
$rowCompleted = mysqli_fetch_assoc($resultCompleted);
$completedCount = $rowCompleted['completedCount'];
?>

<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
        <nav>
            <!-- Main Navigation -->
            <div class="navbar-title">
                <span>Main Navigation</span>
            </div>
            <ul class="main-navigation-menu">
                <li>
                    <a href="dashboard.php">
                        <div class="item-content">
                            <div class="item-media"><i class="ti-home"></i></div>
                            <div class="item-inner"><span class="title"> Dashboard </span></div>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="create-appointment.php">
                        <div class="item-content">
                            <div class="item-media"><i class="ti-pencil-alt"></i></div>
                            <div class="item-inner"><span class="title"> Schedule Appointment </span></div>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media"><i class="ti-layout-tab"></i></div>
                            <div class="item-inner">
                                <span class="title"> My Appointments </span>
                                <?php if ($appointmentCount > 0 || $pendingCount > 0 || $cancelledCount > 0 || $completedCount > 0): ?>
                                    <span class="badge badge-warning">
                                    <?php echo $appointmentCount + $pendingCount + $cancelledCount + $completedCount; ?></span>
                                <?php endif; ?>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="appointment.php">
                                <span class="title"> Scheduled </span>
                                <?php if ($appointmentCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $appointmentCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="new-appointment.php">
                                <span class="title"> Pending </span>
                                <?php if ($pendingCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $pendingCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="completed-appointment.php">
                                <span class="title"> Completed </span>
                                <?php if ($completedCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $completedCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="cancelled-appointment.php">
                                <span class="title"> Cancelled </span>
                                <?php if ($cancelledCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $cancelledCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media"><i class="ti-user"></i></div>
                            <div class="item-inner">
                                <span class="title"> Parental Control </span>
                                <?php if ($famAptCount > 0 || $famPndgAptCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $famAptCount + $famPndgAptCount ; ?></span>
                                <?php endif; ?>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
						<li>
							<a href="child-appointment.php">
								<span class="title"> Scheduled </span>
                                <?php if ($famAptCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $famAptCount; ?></span>
                                <?php endif; ?>
							</a>
						</li>
                        <li>
							<a href="view-child-appointment-list.php">
								<span class="title"> Pending </span>
                                <?php if ($famPndgAptCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $famPndgAptCount; ?></span>
                                <?php endif; ?>
							</a>
						</li>
                        <li>
                            <a href="child-list.php">
                                <span class="title"> Fam Members </span>
                            </a>
                        </li>
                        <li>
                            <a href="add-child-account.php">
                                <span class="title"> Add Member </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="view-medhistory.php">
                        <div class="item-content">
                            <div class="item-media"><i class="ti-list"></i></div>
                            <div class="item-inner"><span class="title"> Dental Record </span></div>
                        </div>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>


<style>
.badge-warning {
    background-color:rgba(255, 0, 0, 0.94);
    color: white;
    font-size: 12px;
    padding: 5px 8px;
    border-radius: 50%;
}
</style>