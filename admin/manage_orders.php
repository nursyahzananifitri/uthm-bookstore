<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdmin();

// Handle order actions
if (isset($_GET['update'])) {
    $order_id = intval($_GET['order_id']);
    $status = $_GET['status'];
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE order_id = $order_id");
    $success = "Order status updated!";
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <h1>🛒 Manage Orders</h1>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row mt-4">
        <?php
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $colors = ['warning', 'info', 'primary', 'success', 'danger'];
        
        foreach ($statuses as $i => $status) {
            $count = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) as count FROM orders WHERE status = '$status'"))['count'];
        ?>
        <div class="col-md-2">
            <div class="card text-white bg-<?php echo $colors[$i]; ?> mb-3">
                <div class="card-body text-center p-2">
                    <h6><?php echo ucfirst($status); ?></h6>
                    <h4><?php echo $count; ?></h4>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">All Orders</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Book</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT o.*, u.username, b.title 
                                FROM orders o 
                                JOIN users u ON o.user_id = u.user_id 
                                LEFT JOIN books b ON o.book_id = b.book_id 
                                ORDER BY o.order_date DESC";
                        $result = mysqli_query($conn, $sql);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while ($order = mysqli_fetch_assoc($result)) {
                                $badge_color = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'shipped' => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                        ?>
                        <tr>
                            <td>#<?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo htmlspecialchars($order['title']); ?></td>
                            <td>RM <?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $badge_color[$order['status']]; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-secondary dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        Change
                                    </button>
                                    <div class="dropdown-menu">
                                        <?php foreach ($statuses as $status): ?>
                                        <a class="dropdown-item" 
                                           href="?update=1&order_id=<?php echo $order['order_id']; ?>&status=<?php echo $status; ?>">
                                            Set as <?php echo ucfirst($status); ?>
                                        </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php }
                        } else { ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-info">
                                    No orders found.
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>