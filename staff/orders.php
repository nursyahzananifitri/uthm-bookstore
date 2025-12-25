<?php
include '../includes/config.php';
include '../includes/auth.php';
requireStaff();

// Handle order actions
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update order status
    if (isset($_POST['update_status'])) {
        $order_id = intval($_POST['order_id']);
        $status = $_POST['status'];
        
        $sql = "UPDATE orders SET status = ? WHERE order_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $status, $order_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "✅ Order status updated to " . ucfirst($status) . "!";
        } else {
            $error = "❌ Error updating order status";
        }
    }
}

// Filter orders by status
$status_filter = $_GET['status'] ?? 'all';
$view_order = $_GET['view'] ?? 0;

if ($view_order > 0) {
    // View single order details
    $order_sql = "SELECT o.*, u.username, u.email, u.phone 
                  FROM orders o 
                  JOIN users u ON o.user_id = u.user_id 
                  WHERE o.order_id = ?";
    $stmt = mysqli_prepare($conn, $order_sql);
    mysqli_stmt_bind_param($stmt, "i", $view_order);
    mysqli_stmt_execute($stmt);
    $order_result = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($order_result);
    
    if (!$order) {
        header("Location: orders.php");
        exit();
    }
    
    // Get order items
    $items_sql = "SELECT oi.*, b.title, b.author, b.price 
                  FROM order_items oi 
                  JOIN books b ON oi.book_id = b.book_id 
                  WHERE oi.order_id = ?";
    $stmt = mysqli_prepare($conn, $items_sql);
    mysqli_stmt_bind_param($stmt, "i", $view_order);
    mysqli_stmt_execute($stmt);
    $items_result = mysqli_stmt_get_result($stmt);
}

// Build WHERE clause for orders list
$where = "";
if ($status_filter != 'all') {
    $where = "WHERE o.status = '$status_filter'";
}

// Get orders for listing
$orders_sql = "SELECT o.*, u.username 
               FROM orders o 
               JOIN users u ON o.user_id = u.user_id 
               $where 
               ORDER BY o.created_at DESC";
$orders_result = mysqli_query($conn, $orders_sql);

// Counts for tabs
$counts = [
    'all' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'],
    'pending' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'"))['count'],
    'processing' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'processing'"))['count'],
    'completed' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'completed'"))['count'],
    'cancelled' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'cancelled'"))['count']
];
?>

<div class="container mt-4">
    <h1>📦 Manage Orders</h1>
    
    <!-- Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($view_order > 0): ?>
        <!-- Single Order View -->
        <div class="mb-3">
            <a href="orders.php?status=<?php echo $status_filter; ?>" class="btn btn-secondary">← Back to Orders</a>
        </div>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Order #<?php echo $order['order_id']; ?> - Details</h5>
            </div>
            <div class="card-body">
                <!-- Order Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Customer Information</h6>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Order Information</h6>
                        <p><strong>Order Date:</strong> <?php echo date('F j, Y H:i', strtotime($order['created_at'])); ?></p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-<?php 
                                echo $order['status'] == 'completed' ? 'success' : 
                                     ($order['status'] == 'processing' ? 'warning' : 
                                     ($order['status'] == 'pending' ? 'danger' : 'secondary'));
                            ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </p>
                        
                        <!-- Status Update Form -->
                        <form method="POST" class="mt-3">
                            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                            <div class="input-group">
                                <select class="form-select" name="status" required>
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Order Items -->
                <h6>Order Items</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Author</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total = 0;
                            while ($item = mysqli_fetch_assoc($items_result)): 
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                                    <td><?php echo htmlspecialchars($item['author']); ?></td>
                                    <td>RM <?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>RM <?php echo number_format($subtotal, 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                <td><strong>RM <?php echo number_format($total, 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Shipping Info -->
                <div class="mt-4">
                    <h6>Shipping Address</h6>
                    <p><?php echo nl2br(htmlspecialchars($order['shipping_address'] ?? 'No shipping address provided')); ?></p>
                </div>
            </div>
        </div>
        
    <?php else: ?>
        <!-- Orders List -->
        <div class="card mb-4">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $status_filter == 'all' ? 'active' : ''; ?>" 
                           href="orders.php?status=all">
                            All <span class="badge bg-secondary"><?php echo $counts['all']; ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $status_filter == 'pending' ? 'active' : ''; ?>" 
                           href="orders.php?status=pending">
                            ⚠️ Pending <span class="badge bg-danger"><?php echo $counts['pending']; ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $status_filter == 'processing' ? 'active' : ''; ?>" 
                           href="orders.php?status=processing">
                            🔄 Processing <span class="badge bg-warning"><?php echo $counts['processing']; ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $status_filter == 'completed' ? 'active' : ''; ?>" 
                           href="orders.php?status=completed">
                            ✅ Completed <span class="badge bg-success"><?php echo $counts['completed']; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if (mysqli_num_rows($orders_result) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($order = mysqli_fetch_assoc($orders_result)): ?>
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
                                        <a href="orders.php?view=<?php echo $order['order_id']; ?>&status=<?php echo $status_filter; ?>" 
                                           class="btn btn-sm btn-info">View</a>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Update status?')">
                                            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                            <select name="status" class="form-select form-select-sm d-inline" style="width: auto;" 
                                                    onchange="this.form.submit()">
                                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        No <?php echo $status_filter != 'all' ? $status_filter : ''; ?> orders found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>