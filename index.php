<?php
// Landing page - redirects logged-in users to their dashboard
session_start();

// If admin is logged in, go to admin dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}

// If student is logged in, go to student dashboard
if (isset($_SESSION['student_db_id'])) {
    header("Location: student/dashboard.php");
    exit();
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero">
    <h1>University <span>Dormitory</span><br>Management System</h1>
    <p>A simple system to manage dormitory blocks, rooms, and student assignments efficiently.</p>
    <div class="hero-buttons">
        <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="register.php" class="btn btn-success"><i class="fas fa-user-plus"></i> Register</a>
    </div>

    <!-- Feature Cards -->
    <div class="features-grid">
        <div class="feature-card">
            <i class="fas fa-building"></i>
            <h3>Block Management</h3>
            <p>Organize dormitory blocks with ease.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-door-open"></i>
            <h3>Dorm Allocation</h3>
            <p>Assign students to dorms with capacity and gender checks.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-user-graduate"></i>
            <h3>Student Portal</h3>
            <p>Students can view their dorm info and roommates.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
