
<?php
include_once __DIR__ . "/app_config.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isStudentLoggedIn = isset($_SESSION['student_id']) && $_SESSION['student_id'] !== '';
$user = $isStudentLoggedIn ? $_SESSION['student_id'] : "Login";
?>

<header id="main-header">

    <button id="sidebar-toggle" class="mobile-toggle sidebar-trigger" type="button" aria-label="Toggle sidebar" aria-controls="main-sidebar" aria-expanded="false">
        <i class="fas fa-sliders-h"></i>
    </button>

    <div id="logo-box" class="logo-box">
        <a id="logo-link" href="<?php echo app_url('index.php'); ?>">
            <img id="logo-img"
     src="<?php echo app_url('assets/images/logo-removebg-preview (1).png'); ?>"
     alt="Logo">
        </a>
    </div>

    <nav id="main-nav" class="main-nav">
        <ul id="nav-list" class="nav-list">

            <li class="nav-item" id="nav-home">
                <a href="<?php echo app_url('index.php'); ?>#home-section" class="nav-link">Home</a>
            </li>

            <li class="nav-item" id="nav-about">
                <a href="<?php echo app_url('index.php'); ?>#about-section" class="nav-link">About</a>
            </li>

            <li class="nav-item" id="nav-facility">
                <a href="<?php echo app_url('index.php'); ?>#facilities-section" class="nav-link">Facilities</a>
            </li>

            <li class="nav-item" id="nav-contact">
                <a href="<?php echo app_url('index.php'); ?>#contact-us" class="nav-link">Contact</a>
            </li>

            <li class="nav-item user-item" id="nav-user">
                <?php if ($isStudentLoggedIn): ?>
                    <button id="user-menu-toggle" class="user-menu-toggle" type="button" aria-label="Open account menu" aria-expanded="false">
                        <span id="username"><?php echo htmlspecialchars($user); ?></span>
                        <i class="fas fa-user-circle" id="user-icon"></i>
                    </button>
                    <div id="user-menu-panel" class="user-menu-panel">
                        <p class="user-menu-title">Student Account</p>
                        <p class="user-menu-id"><?php echo htmlspecialchars($user); ?></p>
                        <a href="<?php echo app_url('students/add_student.php'); ?>">Admission Form</a>
                        <a href="<?php echo app_url('fees/add_fee.php'); ?>">Fee Status</a>
                        <a href="<?php echo app_url('logout.php'); ?>" class="logout-link">Logout</a>
                    </div>
                <?php else: ?>
                    <a id="login-link" href="<?php echo app_url('auth/login.php'); ?>">
                        <span id="username">Login</span>
                        <i class="fas fa-user-circle" id="user-icon"></i>
                    </a>
                <?php endif; ?>
            </li>

        </ul>
    </nav>

    <button id="menu-toggle" class="mobile-toggle menu-trigger" type="button" aria-label="Toggle menu" aria-controls="nav-list" aria-expanded="false">
        <i class="fas fa-compass"></i>
    </button>

</header>
