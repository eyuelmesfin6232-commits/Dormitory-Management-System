<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

// Get counts for dashboard stats
$blocks_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM blocks"))['total'];
$dorms_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM dorms"))['total'];
$students_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$assignments_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM dorm_assignments"))['total'];

// Get recent students
$recent_students = mysqli_query($conn, "SELECT s.*, da.dorm_id, d.dorm_number, b.block_name 
    FROM students s 
    LEFT JOIN dorm_assignments da ON s.id = da.student_id 
    LEFT JOIN dorms d ON da.dorm_id = d.id 
    LEFT JOIN blocks b ON d.block_id = b.id 
    ORDER BY s.created_at DESC LIMIT 5");

include '../includes/header.php';
?>

<div class="page-header">
    <h1>Admin Dashboard</h1>
    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-building"></i></div>
        <div class="stat-info">
            <h3><?php echo $blocks_count; ?></h3>
            <p>Total Blocks</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-door-open"></i></div>
        <div class="stat-info">
            <h3><?php echo $dorms_count; ?></h3>
            <p>Total Dorms</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
            <h3><?php echo $students_count; ?></h3>
            <p>Total Students</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-clipboard-check"></i></div>
        <div class="stat-info">
            <h3><?php echo $assignments_count; ?></h3>
            <p>Assigned Students</p>
        </div>
    </div>
</div>

<!-- Recent Students Table -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-clock"></i> Recent Students</h2>
        <a href="students.php" class="btn btn-primary btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Assigned Dorm</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($recent_students) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($recent_students)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo strtolower($row['gender']); ?>">
                                <?php echo $row['gender']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['dorm_number']): ?>
                                <?php echo htmlspecialchars($row['block_name'] . ' - ' . $row['dorm_number']); ?>
                            <?php else: ?>
                                <span class="badge badge-warning">Not Assigned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center; color:#94a3b8;">No students yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
