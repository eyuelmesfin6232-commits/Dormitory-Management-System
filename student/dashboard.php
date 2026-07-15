<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_db_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$student_id = $_SESSION['student_db_id'];

// Get student info
$student_result = mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id");
$student = mysqli_fetch_assoc($student_result);

// Get dorm assignment info
$assignment_result = mysqli_query($conn, "SELECT da.*, d.dorm_number, d.capacity, d.gender, b.block_name, b.description as block_desc
    FROM dorm_assignments da 
    JOIN dorms d ON da.dorm_id = d.id 
    JOIN blocks b ON d.block_id = b.id 
    WHERE da.student_id = $student_id");
$assignment = mysqli_fetch_assoc($assignment_result);

// Get roommates if assigned
$roommates = null;
if ($assignment) {
    $dorm_id = $assignment['dorm_id'];
    $roommates = mysqli_query($conn, "SELECT s.full_name, s.student_id 
        FROM dorm_assignments da 
        JOIN students s ON da.student_id = s.id 
        WHERE da.dorm_id = $dorm_id AND da.student_id != $student_id
        ORDER BY s.full_name");
    
    // Count occupancy
    $occupancy_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM dorm_assignments WHERE dorm_id = $dorm_id");
    $occupancy = mysqli_fetch_assoc($occupancy_result)['total'];
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1>Welcome, <?php echo htmlspecialchars($student['full_name']); ?>!</h1>
    <p>Student ID: <?php echo htmlspecialchars($student['student_id']); ?></p>
</div>

<?php if ($assignment): ?>
    <!-- Dorm Info Card -->
    <div class="dorm-info-card">
        <h2><i class="fas fa-door-open"></i> Your Dorm Information</h2>
        <div class="dorm-details">
            <div class="dorm-detail-item">
                <label>Block</label>
                <span><?php echo htmlspecialchars($assignment['block_name']); ?></span>
            </div>
            <div class="dorm-detail-item">
                <label>Dorm Number</label>
                <span><?php echo htmlspecialchars($assignment['dorm_number']); ?></span>
            </div>
            <div class="dorm-detail-item">
                <label>Gender</label>
                <span><?php echo $assignment['gender']; ?></span>
            </div>
            <div class="dorm-detail-item">
                <label>Occupancy</label>
                <span><?php echo $occupancy . ' / ' . $assignment['capacity']; ?></span>
            </div>
        </div>
    </div>

    <!-- Roommates -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-users"></i> Your Roommates</h2>
        </div>
        <?php if (mysqli_num_rows($roommates) > 0): ?>
            <ul class="roommates-list">
                <?php while ($mate = mysqli_fetch_assoc($roommates)): ?>
                <li>
                    <i class="fas fa-user"></i>
                    <div>
                        <strong><?php echo htmlspecialchars($mate['full_name']); ?></strong>
                        <br>
                        <small style="color:#64748b;"><?php echo htmlspecialchars($mate['student_id']); ?></small>
                    </div>
                </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p style="padding:1rem; color:#64748b;">No roommates yet. You are the only one in this dorm.</p>
        <?php endif; ?>
    </div>

<?php else: ?>
    <!-- No Assignment -->
    <div class="card">
        <div class="no-assignment">
            <i class="fas fa-bed"></i>
            <h3>No Dorm Assigned Yet</h3>
            <p>You have not been assigned to a dorm. Please contact the admin for dorm assignment.</p>
        </div>
    </div>
<?php endif; ?>

<!-- Student Info Card -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-id-card"></i> Your Profile</h2>
    </div>
    <div class="table-responsive">
        <table>
            <tr>
                <th style="width:150px;">Student ID</th>
                <td><?php echo htmlspecialchars($student['student_id']); ?></td>
            </tr>
            <tr>
                <th>Full Name</th>
                <td><?php echo htmlspecialchars($student['full_name']); ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td>
                    <span class="badge badge-<?php echo strtolower($student['gender']); ?>">
                        <?php echo $student['gender']; ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $student['email'] ? htmlspecialchars($student['email']) : 'Not provided'; ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo $student['phone'] ? htmlspecialchars($student['phone']) : 'Not provided'; ?></td>
            </tr>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
