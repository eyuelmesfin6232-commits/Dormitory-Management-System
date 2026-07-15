<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dormitory Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php
    // Figure out the base path for CSS/JS links
    // If we are inside admin/ or student/ folder, go one level up
    $base = '';
    $current_dir = basename(dirname($_SERVER['PHP_SELF']));
    if ($current_dir == 'admin' || $current_dir == 'student') {
        $base = '../';
    }
    ?>
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="nav-brand">
        <i class="fas fa-building"></i>
        <span>DormManager</span>
    </div>
    <button class="nav-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    <div class="nav-links">
        <?php if (isset($_SESSION['admin_id'])): ?>
            <!-- Admin Navigation -->
            <a href="<?php echo $base; ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?php echo $base; ?>admin/blocks.php"><i class="fas fa-cube"></i> Blocks</a>
            <a href="<?php echo $base; ?>admin/dorms.php"><i class="fas fa-door-open"></i> Dorms</a>
            <a href="<?php echo $base; ?>admin/students.php"><i class="fas fa-user-graduate"></i> Students</a>
            <a href="<?php echo $base; ?>logout.php" class="nav-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php elseif (isset($_SESSION['student_db_id'])): ?>
            <!-- Student Navigation -->
            <a href="<?php echo $base; ?>student/dashboard.php"><i class="fas fa-home"></i> My Dorm</a>
            <a href="<?php echo $base; ?>logout.php" class="nav-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php else: ?>
            <!-- Guest Navigation -->
            <a href="<?php echo $base; ?>index.php"><i class="fas fa-home"></i> Home</a>
            <a href="<?php echo $base; ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="<?php echo $base; ?>register.php"><i class="fas fa-user-plus"></i> Register</a>
        <?php endif; ?>
    </div>
</nav>

<!-- Sidebar for mobile -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-building"></i>
        <span>DormManager</span>
        <button class="sidebar-close" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
    </div>
    <div class="sidebar-links">
        <?php if (isset($_SESSION['admin_id'])): ?>
            <a href="<?php echo $base; ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?php echo $base; ?>admin/blocks.php"><i class="fas fa-cube"></i> Blocks</a>
            <a href="<?php echo $base; ?>admin/dorms.php"><i class="fas fa-door-open"></i> Dorms</a>
            <a href="<?php echo $base; ?>admin/students.php"><i class="fas fa-user-graduate"></i> Students</a>
            <a href="<?php echo $base; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php elseif (isset($_SESSION['student_db_id'])): ?>
            <a href="<?php echo $base; ?>student/dashboard.php"><i class="fas fa-home"></i> My Dorm</a>
            <a href="<?php echo $base; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php else: ?>
            <a href="<?php echo $base; ?>index.php"><i class="fas fa-home"></i> Home</a>
            <a href="<?php echo $base; ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="<?php echo $base; ?>register.php"><i class="fas fa-user-plus"></i> Register</a>
        <?php endif; ?>
    </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- Main Content Wrapper -->
<div class="main-content">
