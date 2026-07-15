<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = $_POST['role'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    if ($role == 'admin') {
        // Admin login
        $sql = "SELECT * FROM admins WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                header("Location: admin/dashboard.php");
                exit();
            } else {
                $error = "Wrong password!";
            }
        } else {
            $error = "Admin not found!";
        }
    } else {
        // Student login
        $sql = "SELECT * FROM students WHERE student_id = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $student = mysqli_fetch_assoc($result);
            if (password_verify($password, $student['password'])) {
                $_SESSION['student_db_id'] = $student['id'];
                $_SESSION['student_name'] = $student['full_name'];
                $_SESSION['student_id'] = $student['student_id'];
                header("Location: student/dashboard.php");
                exit();
            } else {
                $error = "Wrong password!";
            }
        } else {
            $error = "Student ID not found!";
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
        <p class="subtitle">Choose your role and enter your credentials</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <!-- Role selector tabs -->
            <div class="role-tabs">
                <button type="button" class="role-tab active" onclick="selectRole('admin', this)">
                    <i class="fas fa-user-shield"></i> Admin
                </button>
                <button type="button" class="role-tab" onclick="selectRole('student', this)">
                    <i class="fas fa-user-graduate"></i> Student
                </button>
            </div>
            <input type="hidden" name="role" id="roleInput" value="admin">

            <div class="form-group">
                <label id="usernameLabel">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Enter username">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter password">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="auth-footer">
            <p>Student? <a href="register.php">Register here</a></p>
        </div>
    </div>
</div>

<script>
// Switch between Admin and Student login
function selectRole(role, btn) {
    document.getElementById('roleInput').value = role;

    // Update active tab
    var tabs = document.querySelectorAll('.role-tab');
    tabs.forEach(function(tab) { tab.classList.remove('active'); });
    btn.classList.add('active');

    // Update label
    var label = document.getElementById('usernameLabel');
    if (role == 'admin') {
        label.textContent = 'Username';
    } else {
        label.textContent = 'Student ID';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
