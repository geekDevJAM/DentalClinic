<?php
// Include your database connection
include('include/config.php');

$staffEmail = $_SESSION['dlogin'];

$query = mysqli_query($con, "SELECT branchDeployment FROM staffs WHERE staffEmail = '$staffEmail'");
$staffData = mysqli_fetch_assoc($query);
$staffBranch = $staffData['branchDeployment'];


// Get the count of Pending appointments
$sqlPending = "SELECT COUNT(*) AS pendingCount 
        FROM newappointment 
        WHERE newappointment.branch = '$staffBranch'";
$result = mysqli_query($con, $sqlPending);
$row = mysqli_fetch_assoc($result);
$pendingCount = $row['pendingCount'];


$sqlCancelled = "SELECT COUNT(*) AS cancelledCount 
                FROM cancelled
                WHERE cancelled.branch = '$staffBranch' 
                AND cancelled.staffNotif = 1";
$resultCancelled = mysqli_query($con, $sqlCancelled);
$rowCancelled = mysqli_fetch_assoc($resultCancelled);
$cancelledCount = $rowCancelled['cancelledCount'];


$sqlCancelled = "SELECT COUNT(*) AS todayCount 
                FROM appointment
                WHERE appointment.branch = '$staffBranch'
                AND appointmentDate = CURDATE()";
$resultCancelled = mysqli_query($con, $sqlCancelled);
$rowToday = mysqli_fetch_assoc($resultCancelled);
$todayCount = $rowToday['todayCount'];







?>

<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
        <nav>
            <!-- start: MAIN NAVIGATION MENU -->
            <div class="navbar-title">
                <span>Main Navigation</span>
            </div>
            <ul class="main-navigation-menu">
                <li>
                    <a href="dashboard.php">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-home"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Dashboard </span>
                            </div>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-layout-tab"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Appointments </span>
                                <?php if ($pendingCount > 0 || $cancelledCount > 0 || $todayCount): ?>
                                    <span class="badge badge-warning" id="pendingCountBadge"><?php echo $pendingCount + $cancelledCount + $todayCount; ?></span>
                                <?php endif; ?>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="appointment-list.php">
                                <span class="title"> Todays </span>
                                <?php if ($todayCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $todayCount; ?></span>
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
                            <div class="item-media">
                                <i class="ti-files"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Contact us Queries </span>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="unread-queries.php">
                                <span class="title"> Unread Query </span>
                            </a>
                        </li>
                        <li>
                            <a href="read-query.php">
                                <span class="title"> Read Query </span>
                            </a>
                        </li>
                    </ul>
                </li>  

                <li>
                    <a href="search.php">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-search"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Search Patient </span>
                            </div>
                        </div>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</div>

<style>
.badge-warning {
    background-color:rgb(255, 0, 0);
    color: white;
    font-size: 12px;
    padding: 5px 8px;
    border-radius: 50%;
}
</style>