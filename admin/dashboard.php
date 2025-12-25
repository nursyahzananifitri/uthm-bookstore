<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is admin
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    echo "<div class='container mt-4'>";
    echo "<div class='alert alert-danger'>Access Denied: Admin privileges required.</div>";
    echo "</div>";
    include '../includes/footer.php';
    exit();
}

// Get statistics
$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books"))['count'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$total_orders = 0; // Will implement later
?>

<div class="container mt-4">
    <h1>Admin Dashboard</h1>
    <div class="alert alert-success">
        <strong>Welcome, <?php echo $_SESSION['username']; ?>!</strong> You are logged in as Administrator.
    </div>
    
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Books</h5>
                    <p class="card-text display-6"><?php echo $total_books; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text display-6"><?php echo $total_users; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text display-6"><?php echo $total_orders; ?></p>
                </div>
            </div>
        </div>
        <!-- Add this to show pending books -->
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body text-center">
                    <h1>📚</h1>
                    <?php
                    $pending_count = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as count FROM books WHERE status = 'pending'"));
                    ?>
                    <h3><?php echo $pending_count['count']; ?></h3>
                    <p class="card-text">Books Pending</p>
                    <a href="approve_books.php" class="btn btn-light">Review Now</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body text-center">
                    <h1>🛒</h1>
                    <?php
                    // When you create orders table
                    $pending_orders = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'"));
                    ?>
                   <h3><?php echo $pending_orders['count'] ?? '0'; ?></h3>
                    <p>Orders Pending</p>
                    <a href="manage_orders.php" class="btn btn-light">Manage →</a>
                </div>
            </div>
        </div>

<?php include '../includes/footer.php'; ?>