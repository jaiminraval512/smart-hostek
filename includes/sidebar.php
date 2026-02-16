<?php include_once __DIR__ . "/app_config.php"; ?>
<aside class="sidebar" id="main-sidebar">

    <div class="sidebar-mobile-head">
        <h3 class="side-title">Dashboard</h3>
        <button id="sidebar-close" class="sidebar-close" type="button" aria-label="Close sidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <ul class="side-list">

        <li class="side-item">
            <a href="<?php echo app_url('index.php'); ?>">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
        </li>

        <li class="side-item">
            <a href="<?php echo app_url('students/add_student.php'); ?>">
                <i class="fas fa-user-graduate"></i>
                <span>Students</span>
            </a>
        </li>

        <li class="side-item">
            <a href="<?php echo app_url('students/add_student.php'); ?>">
                <i class="fas fa-user-plus"></i>
                <span>Admission-form</span>
            </a>
        </li>

        <li class="side-item">
            <a href="<?php echo app_url('rooms/rooms.php'); ?>">
                <i class="fas fa-bed"></i>
                <span>Rooms</span>
            </a>
        </li>


        <li class="side-item">
            <a href="<?php echo app_url('attendance/view_attendance.php'); ?>">
                <i class="fas fa-clipboard-check"></i>
                <span>Attendance</span>
            </a>
        </li>

        <li class="side-item">
            <a href="<?php echo app_url('weekly_menu.php'); ?>">
                <i class="fas fa-utensils"></i>
                <span>Mess Menu</span>
            </a>
        </li>

        <li class="side-item">
            <a href="<?php echo app_url('fees/add_fee.php'); ?>">
                <i class="fas fa-money-bill"></i>
                <span>Fees</span>
            </a>
        </li>
        <li class="side-item">
            <a href="<?php echo app_url('students/apply_leave.php'); ?>">
                <i class="fas fa-calendar-minus"></i>
                <span>Leave Report</span>
            </a>
        </li>
        <li class="side-item">
            <a href="<?php echo app_url('complaint.php'); ?>">
                <i class="fas fa-comment-dots"></i>
                <span>Complaint</span>
            </a>
        </li>

        <li class="side-item logout">
            <a href="<?php echo app_url('logout.php'); ?>">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>
</aside>

<div id="mobile-overlay" class="mobile-overlay"></div>

<script src="<?php echo app_url('assets/js/script.js'); ?>"></script>
