<?php
// Include your database connection
include('include/config.php');

// Get the count of Today appointments
$sqlToday = "SELECT COUNT(*) AS todayCount FROM appointment WHERE userStatus = 1 AND dentistStatus = 1 AND appointment.appointmentDate = CURDATE()";
$resultToday = mysqli_query($con, $sqlToday);
$rowToday = mysqli_fetch_assoc($resultToday);
$todayCount = $rowToday['todayCount'];

// Get the count of Pending appointments
$sql = "SELECT COUNT(*) 
        AS pendingCount 
        FROM newappointment 
        WHERE userStatus = 1 
        AND dentistStatus = 1
        AND newappointment.adminNotif = 1"; // Adjust the conditions based on database schema
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$pendingCount = $row['pendingCount'];

// Get the count of Cancelled appointments
$sqlCancelled = "SELECT COUNT(*) 
                AS cancelledCount 
                FROM cancelled
                WHERE adminNotif = 1"; 
// Adjust the conditions based on your database schema
$resultCancelled = mysqli_query($con, $sqlCancelled);
$rowCancelled = mysqli_fetch_assoc($resultCancelled);
$cancelledCount = $rowCancelled['cancelledCount'];

// Get the count of Upcoming appointments
$sqlUpcoming = "SELECT COUNT(*) AS upcomingCount FROM appointment WHERE userStatus = 1 AND dentistStatus = 1 AND appointmentDate > CURDATE()"; 
// Adjust the conditions based on database schema
$resultUpcoming = mysqli_query($con, $sqlUpcoming);
$rowUpcoming = mysqli_fetch_assoc($resultUpcoming);
$upcomingCount = $rowUpcoming['upcomingCount'];

// Get the count of Completed appointments
$sqlCompleted = "SELECT COUNT(*) AS completedCount FROM completed WHERE adminNotif = 1"; 
// Adjust based on your schema
$resultCompleted = mysqli_query($con, $sqlCompleted);
$rowCompleted = mysqli_fetch_assoc($resultCompleted);
$completedCount = $rowCompleted['completedCount'];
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
                                <i class="ti-map-alt"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Branch & Services </span>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="clinic-branch.php">
                                <span class="title"> Branch </span>
                            </a>
                        </li>
                        <li>
                            <a href="clinic-services.php">
                                <span class="title"> Services </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-user"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Dentist </span>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="add-dentist.php">
                                <span class="title"> Add Dentist</span>
                            </a>
                        </li>
                        <li>
                            <a href="manage-dentist.php">
                                <span class="title"> Manage Dentist </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-user"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Staff </span>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="add-staff.php">
                                <span class="title"> Add Staff</span>
                            </a>
                        </li>
                        <li>
                            <a href="manage-staffs.php">
                                <span class="title"> Manage Staff </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-user"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Patients </span>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="add-user.php">
                                <span class="title"> Add Patient </span>
                            </a>
                        </li>
                        
                        <li>
                            <a href="manage-users.php">
                                <span class="title"> Manage Patient </span>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-file"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Appointments </span>
                                <?php if ($pendingCount > 0 || $cancelledCount > 0): ?>
                                    <span class="badge badge-warning" id="pendingCountBadge"><?php echo $todayCount + $pendingCount + $cancelledCount + $upcomingCount + $completedCount; ?></span>
                                <?php endif; ?>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="appointment-list.php">
                                <span class="title"> Today </span>
                                <?php if ($todayCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $todayCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="upcoming-appointment.php">
                                <span class="title"> Upcoming </span>
                                <?php if ($upcomingCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $upcomingCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="new-appointment.php">
                                <span class="title new-appointment"> Pending </span>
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
                                </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="patients-list.php">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-layout-tab"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Patient Records </span>
                            </div>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="schedule_settings.php">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-calendar"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Clinic Hours </span>
                            </div>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-files"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title unread-queries"> Contact us Queries </span>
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
                                <span class="title"> Read Query</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="patient-search.php">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-search"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Patient Search </span>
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