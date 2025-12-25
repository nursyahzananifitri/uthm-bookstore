<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/config.php';
include '../includes/header.php';

// Check if user is author
if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] != 'author') {
    header("Location: ../login.php");
    exit();
}

// Optional: You can add future database queries here
$author_id = $_SESSION['user_id'];
?>

<div class="container mt-4">
    <h1>💰 My Earnings</h1>
    
    <div class="alert alert-info">
        <p><i class="fas fa-info-circle"></i> Track your royalty earnings from book sales.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-chart-line"></i> Earnings Report</h5>
        </div>
        <div class="card-body text-center py-5">
            <div class="mb-4">
                <i class="fas fa-coins fa-4x text-warning mb-3"></i>
                <h3>No earnings data available yet</h3>
                <p class="text-muted">Earnings will appear here once your books start selling.</p>
            </div>
            
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Total Earnings</h4>
                        <p class="h2 mb-0">RM 0.00</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="mybooks.php" class="btn btn-primary">
                    <i class="fas fa-book"></i> View My Books
                </a>
                <a href="submit_book.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> Submit New Book
                </a>
            </div>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-body">
            <h5><i class="fas fa-lightbulb"></i> How to Start Earning</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">1. Submit your books for publishing</li>
                <li class="list-group-item">2. Set competitive prices for your books</li>
                <li class="list-group-item">3. Promote your books to readers</li>
                <li class="list-group-item">4. Earn royalties from each sale</li>
                <li class="list-group-item">5. Update your payment information in profile</li>
            </ul>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>