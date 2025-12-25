<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is author
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'author') {
    header("Location: ../login.php");
    exit();
}

$author_id = $_SESSION['user_id'];

// Fetch author's books from database
$books_query = mysqli_query($conn, "SELECT * FROM books WHERE author_id = '$author_id' ORDER BY created_at DESC");
$total_books = mysqli_num_rows($books_query);
?>

<div class="container mt-4">
    <h1>📖 My Books</h1>
    
    <div class="alert alert-info">
        <p>Manage the books you've authored. Click "Add New Book" to submit a new book for publishing.</p>
    </div>

    <?php if ($total_books > 0): ?>
    <!-- Books Table -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">My Published Books (<?php echo $total_books; ?>)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($book = mysqli_fetch_assoc($books_query)): 
                            $status_badge = [
                                'draft' => 'secondary',
                                'pending' => 'warning',
                                'published' => 'success',
                                'rejected' => 'danger'
                            ];
                        ?>
                        <tr>
                            <td>
                                <?php if (!empty($book['cover_image'])): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                                         alt="Cover" width="50" class="img-thumbnail">
                                <?php else: ?>
                                    <div class="bg-light text-center p-2" style="width:50px;height:70px;">
                                        <small>No Cover</small>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($book['title']); ?></strong><br>
                                <small class="text-muted">ISBN: <?php echo $book['isbn'] ?? 'N/A'; ?></small>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo isset($status_badge[$book['status']]) ? $status_badge[$book['status']] : 'secondary'; ?>">
                                    <?php echo ucfirst($book['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($book['price']): ?>
                                    RM <?php echo number_format($book['price'], 2); ?>
                                <?php else: ?>
                                    <span class="text-muted">Not set</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_book.php?id=<?php echo $book['book_id']; ?>" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="view_book.php?id=<?php echo $book['book_id']; ?>" 
                                   class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Add Book Card -->
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <?php if ($total_books == 0): ?>
                <div class="mb-4">
                    <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                    <h3>You haven't published any books yet</h3>
                    <p class="text-muted">Start by adding your first book!</p>
                </div>
            <?php endif; ?>
            
            <div class="mt-4">
                <!-- Fixed: Changed button to link -->
                <a href="submit_book.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus"></i> Add New Book
                </a>
                
                <?php if ($total_books > 0): ?>
                    <a href="earnings.php" class="btn btn-success btn-lg ms-2">
                        <i class="fas fa-chart-line"></i> View Earnings
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Help Section -->
    <div class="card mt-4">
        <div class="card-body">
            <h5><i class="fas fa-question-circle"></i> Need Help?</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">• Ensure your book manuscript is properly formatted</li>
                <li class="list-group-item">• Add a high-quality cover image for better visibility</li>
                <li class="list-group-item">• Set a competitive price for your target audience</li>
                <li class="list-group-item">• Write a compelling book description</li>
                <li class="list-group-item">• Select appropriate categories for your book</li>
                <li class="list-group-item">• Books go through review before publishing</li>
            </ul>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>