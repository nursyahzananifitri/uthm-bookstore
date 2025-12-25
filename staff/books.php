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
    if (isset($_POST['add_book'])) {
        // Add new book
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $isbn = trim($_POST['isbn']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock_quantity']);
        $category_id = intval($_POST['category_id']);
        
        $sql = "INSERT INTO books (title, author, isbn, description, price, stock_quantity, category_id, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssdii", $title, $author, $isbn, $description, $price, $stock, $category_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Book added successfully!";
        } else {
            $error = "Error adding book: " . mysqli_error($conn);
        }
    }
}

// Get all books
$books_result = mysqli_query($conn, "SELECT b.*, c.category_name FROM books b LEFT JOIN categories c ON b.category_id = c.category_id ORDER BY b.created_at DESC");

// Get categories for dropdown
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
?>

<div class="container mt-4">
    <h1>Manage Books</h1>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add Book Form -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Add New Book</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Author *</label>
                            <input type="text" class="form-control" name="author" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">ISBN</label>
                            <input type="text" class="form-control" name="isbn">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Price (RM) *</label>
                            <input type="number" step="0.01" class="form-control" name="price" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" name="stock_quantity" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id">
                                <option value="">Select Category</option>
                                <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                                    <option value="<?php echo $category['category_id']; ?>">
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"></textarea>
                </div>
                
                <button type="submit" name="add_book" class="btn btn-primary">Add Book</button>
            </form>
        </div>
    </div>

    <!-- Books List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Books</h5>
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($books_result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                                <tr>
                                    <td><?php echo $book['book_id']; ?></td>
                                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                                    <td>RM <?php echo number_format($book['price'], 2); ?></td>
                                    <td>
                                        <span class="<?php echo ($book['stock_quantity'] > 0) ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $book['stock_quantity']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($book['category_name']); ?></td>
                                    <td>
                                        <a href="../book.php?id=<?php echo $book['book_id']; ?>" 
                                           class="btn btn-sm btn-info" target="_blank">View</a>
                                        <button class="btn btn-sm btn-warning">Edit</button>
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No books found. Add your first book using the form above.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>