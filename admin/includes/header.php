<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Authority';
$admin_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : 'admin';
?>
<header class="admin-topbar">
    <button id="admin-menu-toggle" class="admin-menu-toggle" type="button" aria-label="Toggle admin sidebar" aria-expanded="false">
        <i class="fas fa-bars-staggered"></i>
    </button>

    <a href="dashboard.php" class="admin-brand">Smart Hostel Admin</a>

    <div class="admin-account">
        <span class="admin-name">Hello Admin, <?php echo htmlspecialchars($admin_name); ?></span>
        <span class="admin-id"><?php echo htmlspecialchars($admin_id); ?></span>
    </div>
</header>
<div id="admin-mobile-overlay" class="admin-mobile-overlay"></div>
<script src="admin.js" defer></script>
