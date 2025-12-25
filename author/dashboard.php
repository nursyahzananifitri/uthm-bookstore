<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/config.php';

// Check if user is author
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'author') {
    header("Location: ../login.php");
    exit();
}

$author_id = $_SESSION['user_id'];

// Fetch author statistics
// Total books published
$books_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM books WHERE author_id = '$author_id' AND status = 'published'");
$books_data = mysqli_fetch_assoc($books_query);
$total_books = $books_data['total'];

// Total copies sold this month
$monthly_sales_query = mysqli_query($conn, "SELECT SUM(copies_sold) as sold 
                                  FROM royalty_payments 
                                  WHERE author_id = '$author_id' 
                                  AND MONTH(sale_period_start) = MONTH(CURDATE()) 
                                  AND YEAR(sale_period_start) = YEAR(CURDATE())");
$monthly_sales_data = mysqli_fetch_assoc($monthly_sales_query);
$copies_sold_month = $monthly_sales_data['sold'] ? $monthly_sales_data['sold'] : 0;

// Total royalties earned (paid)
$total_royalties_query = mysqli_query($conn, "SELECT SUM(amount_due) as total 
                                    FROM royalty_payments 
                                    WHERE author_id = '$author_id' 
                                    AND payment_status = 'paid'");
$total_royalties_data = mysqli_fetch_assoc($total_royalties_query);
$total_earnings = $total_royalties_data['total'] ? number_format($total_royalties_data['total'], 2) : '0.00';

// Pending royalties (not yet paid)
$pending_royalties_query = mysqli_query($conn, "SELECT SUM(amount_due) as pending 
                                      FROM royalty_payments 
                                      WHERE author_id = '$author_id' 
                                      AND payment_status IN ('pending', 'processing')");
$pending_royalties_data = mysqli_fetch_assoc($pending_royalties_query);
$pending_earnings = $pending_royalties_data['pending'] ? number_format($pending_royalties_data['pending'], 2) : '0.00';

// This month's earnings
$this_month_query = mysqli_query($conn, "SELECT SUM(amount_due) as monthly_earnings 
                               FROM royalty_payments 
                               WHERE author_id = '$author_id' 
                               AND MONTH(sale_period_start) = MONTH(CURDATE()) 
                               AND YEAR(sale_period_start) = YEAR(CURDATE())");
$this_month_data = mysqli_fetch_assoc($this_month_query);
$this_month_earnings = $this_month_data['monthly_earnings'] ? number_format($this_month_data['monthly_earnings'], 2) : '0.00';

include '../includes/header.php';
?>
<div class="container mt-4">
    <h1>✍️ Author Dashboard</h1>
    
    <div class="alert alert-info">
        <h4>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h4>
        <p>You are logged in as an Author. Manage your books and track earnings.</p>
    </div>

    <!-- Quick Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body text-center">
                    <h1>📚</h1>
                    <h3 class="card-title"><?php echo $total_books; ?></h3>
                    <p class="card-text">Books Published</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body text-center">
                    <h1>💰</h1>
                    <h3 class="card-title">RM <?php echo $total_earnings; ?></h3>
                    <p class="card-text">Total Earnings</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body text-center">
                    <h1>⏳</h1>
                    <h3 class="card-title">RM <?php echo $pending_earnings; ?></h3>
                    <p class="card-text">Pending Earnings</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body text-center">
                    <h1>📈</h1>
                    <h3 class="card-title"><?php echo $copies_sold_month; ?></h3>
                    <p class="card-text">Copies Sold This Month</p>
                </div>
            </div>
        </div>
    </div>

    <!-- This Month's Summary -->
    <div class="card mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">📅 This Month's Performance (<?php echo date('F Y'); ?>)</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="alert alert-secondary">
                        <h6>Monthly Earnings:</h6>
                        <h4 class="text-success">RM <?php echo $this_month_earnings; ?></h4>
                        <small>From <?php echo $copies_sold_month; ?> copies sold</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-light">
                        <h6>Next Payment Date:</h6>
                        <h5 class="text-primary">15th <?php echo date('F', strtotime('+1 month')); ?></h5>
                        <small>Payments are processed monthly</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Cards -->
    <h3 class="mt-4 mb-3">Quick Actions</h3>
    <div class="row">
        <div class="col-md-4">
            <a href="mybooks.php" class="text-decoration-none">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body text-center">
                        <h1>📖</h1>
                        <h5 class="card-title">Manage Books</h5>
                        <p class="card-text">View, edit, or submit new books</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4">
            <a href="earnings.php" class="text-decoration-none">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body text-center">
                        <h1>📊</h1>
                        <h5 class="card-title">Detailed Reports</h5>
                        <p class="card-text">View detailed royalty reports</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4">
            <a href="profile.php" class="text-decoration-none">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body text-center">
                        <h1>👤</h1>
                        <h5 class="card-title">Update Profile</h5>
                        <p class="card-text">Update bank & contact details</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <?php
    // Get recent royalty payments
    $recent_query = mysqli_query($conn, "SELECT r.*, b.title, b.price 
                               FROM royalty_payments r
                               JOIN books b ON r.book_id = b.book_id
                               WHERE r.author_id = '$author_id'
                               ORDER BY r.sale_period_start DESC 
                               LIMIT 5");
    
    if ($recent_query && mysqli_num_rows($recent_query) > 0):
    ?>
    <div class="card mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">📝 Recent Sales Activity</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Period</th>
                            <th>Book</th>
                            <th>Copies</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($recent = mysqli_fetch_assoc($recent_query)): ?>
                        <tr>
                            <td><?php echo date('M Y', strtotime($recent['sale_period_start'])); ?></td>
                            <td><?php echo htmlspecialchars($recent['title']); ?></td>
                            <td><?php echo $recent['copies_sold']; ?></td>
                            <td>RM <?php echo number_format($recent['amount_due'], 2); ?></td>
                            <td>
                                <?php 
                                $status_badge = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'paid' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $status = $recent['payment_status'];
                                ?>
                                <span class="badge bg-<?php echo isset($status_badge[$status]) ? $status_badge[$status] : 'secondary'; ?>">
                                    <?php echo ucfirst($status); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <a href="earnings.php" class="btn btn-sm btn-outline-primary">View All Earnings →</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>