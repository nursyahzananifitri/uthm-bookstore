<?php
include 'includes/config.php';
include 'includes/header.php';
?>

<div class="container mt-4">
    <h1>Book Catalog</h1>
    
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="alert alert-info">
        <h4>Welcome, <?php echo $_SESSION['username']; ?>!</h4>
        <p>You are logged in as <?php echo $_SESSION['role']; ?>.</p>
    </div>
    <?php endif; ?>
    
    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="catalog.php" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by title, author...">
                </div>
                <div class="col-md-4">
                    <select name="category_id" class="form-select">
                        <option value="0">All Categories</option>
                        <?php 
                        $categories = mysqli_query($conn, "SELECT * FROM categories");
                        while ($category = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?php echo $category['category_id']; ?>">
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Books Grid -->
    <div class="row">
        <?php
        // Get books from database
        $sql = "SELECT b.*, c.category_name FROM books b LEFT JOIN categories c ON b.category_id = c.category_id ORDER BY b.created_at DESC";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) > 0): 
            while ($book = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-muted">Book Cover</span>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h5>
                            <p class="card-text">
                                <strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?><br>
                                <strong>Category:</strong> <?php echo htmlspecialchars($book['category_name']); ?><br>
                                <strong>Price:</strong> RM <?php echo number_format($book['price'], 2); ?><br>
                                <strong>Stock:</strong> 
                                <span class="<?php echo ($book['stock_quantity'] > 0) ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo ($book['stock_quantity'] > 0) ? $book['stock_quantity'] . ' available' : 'Out of Stock'; ?>
                                </span>
                            </p>
                            
                            <div class="mt-auto">
                                <a href="book.php?id=<?php echo $book['book_id']; ?>" class="btn btn-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; 
        else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <h5>No books found in the catalog.</h5>
                    <p>Please add books through the admin panel.</p>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <a href="admin/books.php" class="btn btn-primary">Add Books</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>