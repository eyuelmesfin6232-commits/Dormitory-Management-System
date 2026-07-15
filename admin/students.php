<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$success = '';
$error = '';

// Handle Add Student
if (isset($_POST['add_student'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if student ID exists
    $check = mysqli_query($conn, "SELECT id FROM students WHERE student_id = '$student_id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Student ID already exists!";
    } else {
        $sql = "INSERT INTO students (student_id, full_name, gender, email, phone, password) 
                VALUES ('$student_id', '$full_name', '$gender', '$email', '$phone', '$password')";
        if (mysqli_query($conn, $sql)) {
            $success = "Student added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Edit Student
if (isset($_POST['edit_student'])) {
    $id = intval($_POST['id']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $sql = "UPDATE students SET student_id = '$student_id', full_name = '$full_name', 
            gender = '$gender', email = '$email', phone = '$phone' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $success = "Student updated successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Delete Student
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM students WHERE id = $id")) {
        $success = "Student deleted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Assign Student to Dorm
if (isset($_POST['assign_student'])) {
    $student_db_id = intval($_POST['student_db_id']);
    $dorm_id = intval($_POST['dorm_id']);

    // Get student gender
    $student_result = mysqli_query($conn, "SELECT gender FROM students WHERE id = $student_db_id");
    $student = mysqli_fetch_assoc($student_result);

    // Get dorm gender and capacity
    $dorm_result = mysqli_query($conn, "SELECT gender, capacity FROM dorms WHERE id = $dorm_id");
    $dorm = mysqli_fetch_assoc($dorm_result);

    // Check gender match
    if ($student['gender'] != $dorm['gender']) {
        $error = "Gender mismatch! This student is " . $student['gender'] . " but the dorm is for " . $dorm['gender'] . " students.";
    } else {
        // Check capacity
        $count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM dorm_assignments WHERE dorm_id = $dorm_id");
        $count = mysqli_fetch_assoc($count_result)['total'];

        if ($count >= $dorm['capacity']) {
            $error = "This dorm is full! (Capacity: " . $dorm['capacity'] . ")";
        } else {
            // Check if student already assigned
            $check = mysqli_query($conn, "SELECT id FROM dorm_assignments WHERE student_id = $student_db_id");
            if (mysqli_num_rows($check) > 0) {
                // Update existing assignment
                $sql = "UPDATE dorm_assignments SET dorm_id = $dorm_id WHERE student_id = $student_db_id";
            } else {
                // New assignment
                $sql = "INSERT INTO dorm_assignments (student_id, dorm_id) VALUES ($student_db_id, $dorm_id)";
            }

            if (mysqli_query($conn, $sql)) {
                $success = "Student assigned to dorm successfully!";
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}

// Handle Unassign Student
if (isset($_GET['unassign'])) {
    $student_db_id = intval($_GET['unassign']);
    if (mysqli_query($conn, "DELETE FROM dorm_assignments WHERE student_id = $student_db_id")) {
        $success = "Student unassigned from dorm.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get student to edit
$edit_student = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $edit_id");
    $edit_student = mysqli_fetch_assoc($result);
}

// Get student to assign
$assign_student = null;
if (isset($_GET['assign'])) {
    $assign_id = intval($_GET['assign']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $assign_id");
    $assign_student = mysqli_fetch_assoc($result);
}

// Get all students with their dorm info
$students = mysqli_query($conn, "SELECT s.*, da.dorm_id, d.dorm_number, d.gender as dorm_gender, b.block_name 
    FROM students s 
    LEFT JOIN dorm_assignments da ON s.id = da.student_id 
    LEFT JOIN dorms d ON da.dorm_id = d.id 
    LEFT JOIN blocks b ON d.block_id = b.id 
    ORDER BY s.created_at DESC");

// Get available dorms for assignment dropdown
$available_dorms = mysqli_query($conn, "SELECT d.*, b.block_name,
    (SELECT COUNT(*) FROM dorm_assignments da WHERE da.dorm_id = d.id) as occupied
    FROM dorms d 
    JOIN blocks b ON d.block_id = b.id 
    ORDER BY b.block_name, d.dorm_number");

include '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-user-graduate"></i> Manage Students</h1>
    <p>Register, edit, delete students and assign them to dorms</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- Assign Student Form (shown when assigning) -->
<?php if ($assign_student): ?>
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-clipboard-check"></i> Assign Student to Dorm</h2>
    </div>
    <p style="margin-bottom:1rem;">
        Assigning: <strong><?php echo htmlspecialchars($assign_student['full_name']); ?></strong> 
        (<?php echo $assign_student['student_id']; ?>) — 
        <span class="badge badge-<?php echo strtolower($assign_student['gender']); ?>"><?php echo $assign_student['gender']; ?></span>
    </p>
    <form method="POST" action="">
        <input type="hidden" name="student_db_id" value="<?php echo $assign_student['id']; ?>">
        <div class="form-row">
            <div class="form-group">
                <label>Select Dorm (<?php echo $assign_student['gender']; ?> dorms only)</label>
                <select name="dorm_id" class="form-control" required>
                    <option value="">Choose a Dorm</option>
                    <?php 
                    mysqli_data_seek($available_dorms, 0);
                    while ($dorm = mysqli_fetch_assoc($available_dorms)):
                        // Only show matching gender dorms that are not full
                        if ($dorm['gender'] == $assign_student['gender'] && $dorm['occupied'] < $dorm['capacity']):
                    ?>
                        <option value="<?php echo $dorm['id']; ?>">
                            <?php echo htmlspecialchars($dorm['block_name'] . ' - Room ' . $dorm['dorm_number']); ?> 
                            (<?php echo $dorm['occupied'] . '/' . $dorm['capacity']; ?>)
                        </option>
                    <?php 
                        endif;
                    endwhile; 
                    ?>
                </select>
            </div>
        </div>
        <button type="submit" name="assign_student" class="btn btn-success"><i class="fas fa-check"></i> Assign</button>
        <a href="students.php" class="btn btn-primary"><i class="fas fa-times"></i> Cancel</a>
    </form>
</div>
<?php endif; ?>

<!-- Add / Edit Student Form -->
<?php if (!$assign_student): ?>
<div class="card">
    <div class="card-header">
        <h2><?php echo $edit_student ? '<i class="fas fa-edit"></i> Edit Student' : '<i class="fas fa-plus"></i> Add New Student'; ?></h2>
    </div>
    <form method="POST" action="">
        <?php if ($edit_student): ?>
            <input type="hidden" name="id" value="<?php echo $edit_student['id']; ?>">
        <?php endif; ?>

        <div class="form-row">
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" name="student_id" class="form-control" required
                    value="<?php echo $edit_student ? htmlspecialchars($edit_student['student_id']) : ''; ?>"
                    placeholder="e.g. UGR/1234/15">
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required
                    value="<?php echo $edit_student ? htmlspecialchars($edit_student['full_name']) : ''; ?>"
                    placeholder="Enter full name">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?php echo ($edit_student && $edit_student['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($edit_student && $edit_student['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                    value="<?php echo $edit_student ? htmlspecialchars($edit_student['email']) : ''; ?>"
                    placeholder="Email (optional)">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control"
                    value="<?php echo $edit_student ? htmlspecialchars($edit_student['phone']) : ''; ?>"
                    placeholder="Phone (optional)">
            </div>
            <?php if (!$edit_student): ?>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Create password">
            </div>
            <?php else: ?>
            <div class="form-group"></div>
            <?php endif; ?>
        </div>

        <?php if ($edit_student): ?>
            <button type="submit" name="edit_student" class="btn btn-warning"><i class="fas fa-save"></i> Update Student</button>
            <a href="students.php" class="btn btn-primary"><i class="fas fa-times"></i> Cancel</a>
        <?php else: ?>
            <button type="submit" name="add_student" class="btn btn-success"><i class="fas fa-plus"></i> Add Student</button>
        <?php endif; ?>
    </form>
</div>
<?php endif; ?>

<!-- Students Table -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-list"></i> All Students</h2>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Assigned Dorm</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $num = 1; while ($row = mysqli_fetch_assoc($students)): ?>
                <tr>
                    <td><?php echo $num++; ?></td>
                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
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
                    <td>
                        <div class="btn-group">
                            <?php if ($row['dorm_number']): ?>
                                <a href="students.php?unassign=<?php echo $row['id']; ?>" 
                                   class="btn btn-warning btn-sm"
                                   onclick="return confirmDelete('Unassign this student from their dorm?')">
                                    <i class="fas fa-times-circle"></i>
                                </a>
                            <?php endif; ?>
                            <a href="students.php?assign=<?php echo $row['id']; ?>" class="btn btn-success btn-sm" title="Assign to Dorm">
                                <i class="fas fa-clipboard-check"></i>
                            </a>
                            <a href="students.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="students.php?delete=<?php echo $row['id']; ?>" 
                               class="btn btn-danger btn-sm" title="Delete"
                               onclick="return confirmDelete('Delete this student?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($students) == 0): ?>
                    <tr><td colspan="6" style="text-align:center; color:#94a3b8;">No students registered yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
