<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdmin();

// Handle user deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    // Prevent deleting yourself
    if ($user_id != $_SESSION['user_id']) {
        $delete_sql = "DELETE FROM users WHERE user_id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "i", $user_id);
        if (mysqli_stmt_execute($delete_stmt)) {
            $success = "User deleted successfully.";
        } else {
            $error = "Error deleting user.";
        }
    } else {
        $error = "You cannot delete your own account.";
    }
}

// Handle role update
if (isset($_POST['update_role'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['role'];
    
    // Prevent changing your own role
    if ($user_id != $_SESSION['user_id']) {
        $update_sql = "UPDATE users SET role = ? WHERE user_id = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, "si", $new_role, $user_id);
        if (mysqli_stmt_execute($update_stmt)) {
            $success = "User role updated successfully.";
        } else {
            $error = "Error updating user role.";
        }
    } else {
        $error = "You cannot change your own role.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <h1>👥 Manage Users</h1>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body text-center">
                    <h5>Total Users</h5>
                    <?php
                    $total_sql = "SELECT COUNT(*) as total FROM users";
                    $total_result = mysqli_query($conn, $total_sql);
                    $total = mysqli_fetch_assoc($total_result);
                    echo '<h3>' . $total['total'] . '</h3>';
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body text-center">
                    <h5>Admins</h5>
                    <?php
                    $admin_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'admin'";
                    $admin_result = mysqli_query($conn, $admin_sql);
                    $admin = mysqli_fetch_assoc($admin_result);
                    echo '<h3>' . $admin['total'] . '</h3>';
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body text-center">
                    <h5>Staff</h5>
                    <?php
                    $staff_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'staff'";
                    $staff_result = mysqli_query($conn, $staff_sql);
                    $staff = mysqli_fetch_assoc($staff_result);
                    echo '<h3>' . $staff['total'] . '</h3>';
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body text-center">
                    <h5>Authors</h5>
                    <?php
                    $author_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'author'";
                    $author_result = mysqli_query($conn, $author_sql);
                    $author = mysqli_fetch_assoc($author_result);
                    echo '<h3>' . $author['total'] . '</h3>';
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">User List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM users ORDER BY user_id DESC";
                        $result = mysqli_query($conn, $sql);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while ($user = mysqli_fetch_assoc($result)) {
                                $is_current_user = ($user['user_id'] == $_SESSION['user_id']);
                                ?>
                                <tr>
                                    <td><?php echo $user['user_id']; ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($user['username']); ?>
                                        <?php if ($is_current_user): ?>
                                            <span class="badge bg-info">You</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if ($is_current_user): ?>
                                            <span class="badge bg-primary"><?php echo htmlspecialchars($user['role']); ?></span>
                                        <?php else: ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="customer" <?php echo $user['role'] == 'customer' ? 'selected' : ''; ?>>Customer</option>
                                                    <option value="author" <?php echo $user['role'] == 'author' ? 'selected' : ''; ?>>Author</option>
                                                    <option value="staff" <?php echo $user['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                </select>
                                                <input type="hidden" name="update_role" value="1">
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                    </td>
                                    <td>
                                        <a href="view_user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if (!$is_current_user): ?>
                                            <a href="?delete=<?php echo $user['user_id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               title="Delete"
                                               onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">No users found.</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>