<?php
include '../includes/config.php';
include '../includes/auth.php';
requireStaff();

// Get statistics for staff dashboard
$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books"))['count'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status != 'completed'"))['count'];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books WHERE stock_quantity < 10"))['count'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'"))['count'];
?>

<div class="container mt-4">
    <h1>👔 Staff Dashboard</h1>
    <div class="alert alert-success">
        <strong>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</strong> You are logged in as Staff.
    </div>
    
    <!-- Quick Stats -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">📚 Total Books</h5>
                    <p class="card-text display-6"><?php echo $total_books; ?></p>
                    <a href="books.php" class="text-white">Manage Books →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">⚠️ Low Stock</h5>
                    <p class="card-text display-6"><?php echo $low_stock; ?></p>
                    <a href="books.php?filter=low_stock" class="text-white">View Low Stock →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">📦 Pending Orders</h5>
                    <p class="card-text display-6"><?php echo $pending_orders; ?></p>
                    <a href="orders.php?status=pending" class="text-white">Process Orders →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">✅ Active Orders</h5>
                    <p class="card-text display-6"><?php echo $total_orders; ?></p>
                    <a href="orders.php" class="text-white">View All Orders →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📚 Quick Book Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="books.php" class="btn btn-outline-primary">View All Books</a>
                        <a href="add_book.php" class="btn btn-outline-success">Add New Book</a>
                        <a href="books.php?filter=low_stock" class="btn btn-outline-warning">Low Stock Alert</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">📦 Quick Order Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="orders.php?status=pending" class="btn btn-outline-danger">Pending Orders</a>
                        <a href="orders.php?status=processing" class="btn btn-outline-warning">Processing Orders</a>
                        <a href="orders.php" class="btn btn-outline-success">All Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">📋 Recent Orders</h5>
        </div>
        <div class="card-body">
            <?php
            $recent_orders_sql = "SELECT o.*, u.username 
                                  FROM orders o 
                                  JOIN users u ON o.user_id = u.user_id 
                                  ORDER BY o.created_at DESC 
                                  LIMIT 5";
            $recent_orders = mysqli_query($conn, $recent_orders_sql);
            
            if (mysqli_num_rows($recent_orders) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                            <tr>
                                <td>#<?php echo $order['order_id']; ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td>RM <?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $order['status'] == 'completed' ? 'success' : 
                                             ($order['status'] == 'processing' ? 'warning' : 
                                             ($order['status'] == 'pending' ? 'danger' : 'secondary'));
                                    ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="orders.php?view=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end">
                    <a href="orders.php" class="btn btn-primary">View All Orders</a>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No recent orders found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>