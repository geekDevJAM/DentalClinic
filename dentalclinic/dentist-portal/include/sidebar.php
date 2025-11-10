<?php
// Start the session and ensure user is logged in
session_start();
if (!isset($_SESSION['dlogin'])) {
    die("Access Denied. Please log in.");
}

// Include the database connection
include('include/config.php');

// Get the logged-in dentist's email from session
$dentEmail = $_SESSION['dlogin'];

// Fetch the dentist's ID securely
$stmt = $con->prepare("SELECT id FROM dentists WHERE dentEmail = ?");
$stmt->bind_param("s", $dentEmail);
$stmt->execute();
$result = $stmt->get_result();
$dentData = $result->fetch_assoc();
$dentId = $dentData['id'] ?? null;
$stmt->close();

if (!$dentId) {
    die("Error: Dentist not found.");
}

// Fetch appointment counts in a single optimized query
// $sqlCounts = "
//     SELECT 
//         (SELECT COUNT(*) FROM cancelled WHERE dentistId = ? AND dentistNotif = 0) AS cancelledCount,
//         (SELECT COUNT(*) FROM appointment WHERE dentistId = ? AND appointmentDate = CURDATE()) AS todayCount,
//         (SELECT COUNT(*) FROM appointment WHERE dentistId = ? AND appointmentDate > CURDATE()) AS upcomingCount
// ";
$sqlCounts = "
    SELECT 
        (SELECT COUNT(*) FROM cancelled WHERE dentistId = ? AND dentistNotif = 0) AS cancelledCount,
        (SELECT COUNT(*) FROM appointment WHERE dentistId = ? AND appointmentDate = CURDATE() AND isRead = 0) AS todayCount,
        (SELECT COUNT(*) FROM appointment WHERE dentistId = ? AND appointmentDate > CURDATE() AND isRead = 0) AS upcomingCount
";


$stmt = $con->prepare($sqlCounts);
$stmt->bind_param("iii", $dentId, $dentId, $dentId);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$cancelledCount = $result['cancelledCount'];
$todayCount = $result['todayCount'];
$upcomingCount = $result['upcomingCount'];
$stmt->close();

// Calculate total pending notifications
$totalCount = $upcomingCount + $cancelledCount + $todayCount;
?>

<?php if ($totalCount > 0): ?>
    <span class="badge badge-warning" id="pendingCountBadge"><?php echo $totalCount; ?></span>
<?php endif; ?>

<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
        <nav>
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

                <!-- Appointments Section -->
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-layout-tab"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Appointments </span>
                                <?php if ($totalCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $totalCount; ?></span>
                                <?php endif; ?>
                                <i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="appointment-list.php" class="mark-as-read" data-type="appointment">
                                <span class="title"> Today </span>
                                <?php if ($todayCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $todayCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="upcoming-appointment.php" class="mark-as-read" data-type="upcoming">
                                <span class="title"> Upcoming </span>
                                <?php if ($upcomingCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $upcomingCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="cancelled-appointment.php" class="mark-as-read" data-type="cancelled">
                                <span class="title"> Cancelled </span>
                                <?php if ($cancelledCount > 0): ?>
                                    <span class="badge badge-warning"><?php echo $cancelledCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Patients Section -->
                <li>
                    <a href="manage-patient.php">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-user"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Patients </span>
                            </div>
                        </div>
                    </a>
                </li>

                <!-- Search Section -->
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
                <!-- Leave Section -->
                <li>
                    <a href="leave-date.php">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-search"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Manage Unavailable Dates</span>
                            </div>
                        </div>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<!-- CSS Styling -->
<style>
/* Badge styling */
.badge-warning {
    background-color: red;
    color: white;
    font-size: 12px;
    padding: 5px 8px;
    border-radius: 50%;
    font-weight: bold;
}
</style>

<!-- JavaScript for notifications -->
<script src="assets/js/notifications.js"></script>
