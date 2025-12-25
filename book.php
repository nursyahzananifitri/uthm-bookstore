<?php
include 'includes/config.php';
include 'includes/header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: catalog.php");
    exit();
}

$book_id = intval($_GET['id']);

// Get book details
$sql = "SELECT b.*, c.category_name 
        FROM books b 
        LEFT JOIN categories c ON b.category_id = c.category_id 
        WHERE b.book_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $book_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Book not found!</div></div>";
    include 'includes/footer.php';
    exit();
}
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="catalog.php">Catalog</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($book['title']); ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Book Image -->
        <div class="col-md-4">
            <?php if (!empty($book['image_path'])): ?>
                <img src="<?php echo $book['image_path']; ?>" class="img-fluid rounded" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>">
            <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                     style="height: 400px;">
                    <span class="text-muted">No Image Available</span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Book Details -->
        <div class="col-md-8">
            <h1><?php echo htmlspecialchars($book['title']); ?></h1>
            <p class="lead">by <?php echo htmlspecialchars($book['author']); ?></p>
            
            <div class="mb-3">
                <span class="badge bg-secondary"><?php echo htmlspecialchars($book['category_name']); ?></span>
                <?php if (!empty($book['isbn'])): ?>
                    <span class="badge bg-light text-dark">ISBN: <?php echo htmlspecialchars($book['isbn']); ?></span>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <h3 class="text-primary">RM <?php echo number_format($book['price'], 2); ?></h3>
            </div>

            <div class="mb-3">
                <strong>Availability:</strong>
                <span class="<?php echo ($book['stock_quantity'] > 0) ? 'text-success' : 'text-danger'; ?>">
                    <?php echo ($book['stock_quantity'] > 0) ? $book['stock_quantity'] . ' in stock' : 'Out of Stock'; ?>
                </span>
            </div>

            <?php if (!empty($book['description'])): ?>
                <div class="mb-3">
                    <h5>Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                </div>
            <?php endif; ?>

            <!-- Add to Cart Form -->
            <form method="POST" action="cart.php?action=add&id=<?php echo $book['book_id']; ?>">
                <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                <div class="row g-3 align-items-center">
                    <div class="col-auto">
                        <label for="quantity" class="col-form-label">Quantity:</label>
                    </div>
                    <div class="col-auto">
                        <input type="number" name="quantity" id="quantity" 
                               class="form-control" value="1" min="1" 
                               max="<?php echo $book['stock_quantity']; ?>" 
                               <?php echo ($book['stock_quantity'] == 0) ? 'disabled' : ''; ?>>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary btn-lg" 
                                <?php echo ($book['stock_quantity'] == 0) ? 'disabled' : ''; ?>>
                            <?php echo ($book['stock_quantity'] == 0) ? 'Out of Stock' : 'Add to Cart'; ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>