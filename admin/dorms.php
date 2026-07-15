<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$success = '';
$error = '';

// Handle Add Dorm
if (isset($_POST['add_dorm'])) {
    $block_id = intval($_POST['block_id']);
    $dorm_number = mysqli_real_escape_string($conn, $_POST['dorm_number']);
    $capacity = intval($_POST['capacity']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    $sql = "INSERT INTO dorms (block_id, dorm_number, capacity, gender) 
            VALUES ($block_id, '$dorm_number', $capacity, '$gender')";
    if (mysqli_query($conn, $sql)) {
        $success = "Dorm added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Edit Dorm
if (isset($_POST['edit_dorm'])) {
    $id = intval($_POST['id']);
    $block_id = intval($_POST['block_id']);
    $dorm_number = mysqli_real_escape_string($conn, $_POST['dorm_number']);
    $capacity = intval($_POST['capacity']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    $sql = "UPDATE dorms SET block_id = $block_id, dorm_number = '$dorm_number', 
            capacity = $capacity, gender = '$gender' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $success = "Dorm updated successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Delete Dorm
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM dorms WHERE id = $id")) {
        $success = "Dorm deleted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get dorm to edit
$edit_dorm = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM dorms WHERE id = $edit_id");
    $edit_dorm = mysqli_fetch_assoc($result);
}

// Get all blocks for dropdown
$blocks = mysqli_query($conn, "SELECT * FROM blocks ORDER BY block_name");

// Get all dorms with block name and occupancy count
$dorms = mysqli_query($conn, "SELECT d.*, b.block_name, 
    (SELECT COUNT(*) FROM dorm_assignments da WHERE da.dorm_id = d.id) as occupied 
    FROM dorms d 
    JOIN blocks b ON d.block_id = b.id 
    ORDER BY b.block_name, d.dorm_number");

include '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-door-open"></i> Manage Dorms</h1>
    <p>Add, edit, and delete dorms. View occupancy status.</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- Add / Edit Dorm Form -->
<div class="card">
    <div class="card-header">
        <h2><?php echo $edit_dorm ? '<i class="fas fa-edit"></i> Edit Dorm' : '<i class="fas fa-plus"></i> Add New Dorm'; ?></h2>
    </div>
    <form method="POST" action="">
        <?php if ($edit_dorm): ?>
            <input type="hidden" name="id" value="<?php echo $edit_dorm['id']; ?>">
        <?php endif; ?>

        <div class="form-row">
            <div class="form-group">
                <label>Block</label>
                <select name="block_id" class="form-control" required>
                    <option value="">Select Block</option>
                    <?php 
                    // Reset pointer for blocks query
                    mysqli_data_seek($blocks, 0);
                    while ($block = mysqli_fetch_assoc($blocks)): ?>
                        <option value="<?php echo $block['id']; ?>" 
                            <?php echo ($edit_dorm && $edit_dorm['block_id'] == $block['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($block['block_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Dorm Number</label>
                <input type="text" name="dorm_number" class="form-control" required
                    value="<?php echo $edit_dorm ? htmlspecialchars($edit_dorm['dorm_number']) : ''; ?>"
                    placeholder="e.g. 101">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Capacity</label>
                <input type="number" name="capacity" class="form-control" required min="1" max="20"
                    value="<?php echo $edit_dorm ? $edit_dorm['capacity'] : '4'; ?>">
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?php echo ($edit_dorm && $edit_dorm['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($edit_dorm && $edit_dorm['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>
        </div>

        <?php if ($edit_dorm): ?>
            <button type="submit" name="edit_dorm" class="btn btn-warning"><i class="fas fa-save"></i> Update Dorm</button>
            <a href="dorms.php" class="btn btn-primary"><i class="fas fa-times"></i> Cancel</a>
        <?php else: ?>
            <button type="submit" name="add_dorm" class="btn btn-success"><i class="fas fa-plus"></i> Add Dorm</button>
        <?php endif; ?>
    </form>
</div>

<!-- Dorms Table -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-list"></i> All Dorms</h2>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Block</th>
                    <th>Dorm Number</th>
                    <th>Gender</th>
                    <th>Capacity</th>
                    <th>Occupancy</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $num = 1; while ($row = mysqli_fetch_assoc($dorms)): ?>
                <tr>
                    <td><?php echo $num++; ?></td>
                    <td><?php echo htmlspecialchars($row['block_name']); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['dorm_number']); ?></strong></td>
                    <td>
                        <span class="badge badge-<?php echo strtolower($row['gender']); ?>">
                            <?php echo $row['gender']; ?>
                        </span>
                    </td>
                    <td><?php echo $row['capacity']; ?></td>
                    <td><?php echo $row['occupied'] . ' / ' . $row['capacity']; ?></td>
                    <td>
                        <?php if ($row['occupied'] >= $row['capacity']): ?>
                            <span class="badge badge-danger">Full</span>
                        <?php elseif ($row['occupied'] > 0): ?>
                            <span class="badge badge-warning">Partial</span>
                        <?php else: ?>
                            <span class="badge badge-success">Empty</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="dorms.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="dorms.php?delete=<?php echo $row['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirmDelete('Delete this dorm? All assignments will be removed!')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($dorms) == 0): ?>
                    <tr><td colspan="8" style="text-align:center; color:#94a3b8;">No dorms added yet. Add a block first!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
