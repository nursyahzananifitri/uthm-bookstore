<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_category'])) {
        $category_name = trim($_POST['category_name']);
        
        if (!empty($category_name)) {
            $sql = "INSERT INTO categories (category_name) VALUES (?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $category_name);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Category added successfully!";
            } else {
                $error = "Error adding category!";
            }
        }
    }
    
    // ADD THIS FOR EDIT/RENAME
    if (isset($_POST['update_category'])) {
        $category_id = $_POST['category_id'];
        $category_name = trim($_POST['category_name']);
        
        if (!empty($category_name)) {
            $sql = "UPDATE categories SET category_name = ? WHERE category_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "si", $category_name, $category_id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Category renamed successfully!";
                // Clear edit mode
                unset($_GET['edit']);
            } else {
                $error = "Error renaming category!";
            }
        }
    }
}

// Handle delete action
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $sql = "DELETE FROM categories WHERE category_id = $delete_id";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Category deleted successfully!";
        // Refresh the page
        echo "<script>window.location.href = 'categories.php';</script>";
        exit();
    } else {
        $error = "Error deleting category: " . mysqli_error($conn);
    }
}

// Get the category being edited
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_query = mysqli_query($conn, "SELECT * FROM categories WHERE category_id = $edit_id");
    $edit_category = mysqli_fetch_assoc($edit_query);
}

// Get all categories
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
?>

<div class="container mt-4">
    <h1>Manage Categories</h1>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add/Edit Category Form -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <?php if ($edit_category): ?>
                    ✏️ Rename Category
                <?php else: ?>
                    ➕ Add New Category
                <?php endif; ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <?php if ($edit_category): ?>
                    <input type="hidden" name="category_id" value="<?php echo $edit_category['category_id']; ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Category Name *</label>
                            <input type="text" class="form-control" name="category_name"
                                    value="<?php echo $edit_category ? htmlspecialchars($edit_category['category_name']) : ''; ?>"
                                    required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <?php if ($edit_category): ?>
                                <button type="submit" name="update_category" class="btn btn-warning w-100 mt-2">
                                    Update Category
                                </button>
                                <a href="categories.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                            <?php else: ?>
                                <button type="submit" name="add_category" class="btn btn-primary w-100 mt-2">
                                    Add Category
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Categories</h5>
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($categories_result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                                <tr>
                                    <td><?php echo $category['category_id']; ?></td>
                                    <td><?php echo htmlspecialchars($category['category_name']); ?></td>
                                    <td>
                                        <a href="?edit=<?php echo $category['category_id']; ?>" 
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <a href="?delete=<?php echo $category['category_id']; ?>" 
                                            class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this category?');">
                                            Delete
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No categories found. Add your first category using the form above.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>