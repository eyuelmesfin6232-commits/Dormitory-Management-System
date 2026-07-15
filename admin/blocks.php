<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$success = '';
$error = '';

// Handle Add Block
if (isset($_POST['add_block'])) {
    $block_name = mysqli_real_escape_string($conn, $_POST['block_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Check if block name already exists
    $check = mysqli_query($conn, "SELECT id FROM blocks WHERE block_name = '$block_name'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Block name already exists!";
    } else {
        $sql = "INSERT INTO blocks (block_name, description) VALUES ('$block_name', '$description')";
        if (mysqli_query($conn, $sql)) {
            $success = "Block added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Edit Block
if (isset($_POST['edit_block'])) {
    $id = intval($_POST['id']);
    $block_name = mysqli_real_escape_string($conn, $_POST['block_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "UPDATE blocks SET block_name = '$block_name', description = '$description' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $success = "Block updated successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Delete Block
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM blocks WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $success = "Block deleted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get block to edit (if editing)
$edit_block = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM blocks WHERE id = $edit_id");
    $edit_block = mysqli_fetch_assoc($result);
}

// Get all blocks with dorm count
$blocks = mysqli_query($conn, "SELECT b.*, COUNT(d.id) as dorm_count 
    FROM blocks b 
    LEFT JOIN dorms d ON b.id = d.block_id 
    GROUP BY b.id 
    ORDER BY b.created_at DESC");

include '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-cube"></i> Manage Blocks</h1>
    <p>Add, edit, and delete dormitory blocks</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- Add / Edit Block Form -->
<div class="card">
    <div class="card-header">
        <h2><?php echo $edit_block ? '<i class="fas fa-edit"></i> Edit Block' : '<i class="fas fa-plus"></i> Add New Block'; ?></h2>
    </div>
    <form method="POST" action="">
        <?php if ($edit_block): ?>
            <input type="hidden" name="id" value="<?php echo $edit_block['id']; ?>">
        <?php endif; ?>

        <div class="form-row">
            <div class="form-group">
                <label>Block Name</label>
                <input type="text" name="block_name" class="form-control" required 
                    value="<?php echo $edit_block ? htmlspecialchars($edit_block['block_name']) : ''; ?>"
                    placeholder="e.g. Block A">
            </div>
            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" class="form-control" 
                    value="<?php echo $edit_block ? htmlspecialchars($edit_block['description']) : ''; ?>"
                    placeholder="e.g. Male dormitory block">
            </div>
        </div>

        <?php if ($edit_block): ?>
            <button type="submit" name="edit_block" class="btn btn-warning"><i class="fas fa-save"></i> Update Block</button>
            <a href="blocks.php" class="btn btn-primary"><i class="fas fa-times"></i> Cancel</a>
        <?php else: ?>
            <button type="submit" name="add_block" class="btn btn-success"><i class="fas fa-plus"></i> Add Block</button>
        <?php endif; ?>
    </form>
</div>

<!-- Blocks Table -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-list"></i> All Blocks</h2>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Block Name</th>
                    <th>Description</th>
                    <th>Dorms</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $num = 1; while ($row = mysqli_fetch_assoc($blocks)): ?>
                <tr>
                    <td><?php echo $num++; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['block_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><span class="badge badge-success"><?php echo $row['dorm_count']; ?> dorms</span></td>
                    <td>
                        <div class="btn-group">
                            <a href="blocks.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="blocks.php?delete=<?php echo $row['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirmDelete('Delete this block? All dorms in this block will also be deleted!')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($blocks) == 0): ?>
                    <tr><td colspan="5" style="text-align:center; color:#94a3b8;">No blocks added yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
