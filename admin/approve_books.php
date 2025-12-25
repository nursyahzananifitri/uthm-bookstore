<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdmin();

// Handle approve/reject
if (isset($_GET['approve'])) {
    $book_id = intval($_GET['approve']);
    mysqli_query($conn, "UPDATE books SET status = 'published' WHERE book_id = $book_id");
    $success = "Book approved!";
}

if (isset($_GET['reject'])) {
    $book_id = intval($_GET['reject']);
    mysqli_query($conn, "UPDATE books SET status = 'rejected' WHERE book_id = $book_id");
    $success = "Book rejected!";
}

// Get pending books
$sql = "SELECT b.*, u.username 
        FROM books b 
        JOIN users u ON b.author_id = u.user_id 
        WHERE b.status = 'pending' 
        ORDER BY b.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <h1>📚 Approve Books</h1>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row">
            <?php while ($book = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars($book['title']); ?></h5>
                        <p><strong>Author:</strong> <?php echo htmlspecialchars($book['username']); ?></p>
                        <p><strong>Price:</strong> RM <?php echo number_format($book['price'], 2); ?></p>
                        <p><?php echo substr($book['description'], 0, 100); ?>...</p>
                        <div class="mt-3">
                            <a href="?approve=<?php echo $book['book_id']; ?>" 
                               class="btn btn-success" 
                               onclick="return confirm('Approve this book?')">✅ Approve</a>
                            <a href="?reject=<?php echo $book['book_id']; ?>" 
                               class="btn btn-danger" 
                               onclick="return confirm('Reject this book?')">❌ Reject</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            No books pending approval.
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>