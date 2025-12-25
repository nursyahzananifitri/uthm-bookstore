<?php
include 'includes/config.php';
include 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if order ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Get order details - CORRECTED QUERY
$order_sql = "SELECT o.*, u.username, u.email, u.phone, u.address 
              FROM orders o 
              JOIN users u ON o.user_id = u.user_id 
              WHERE o.order_id = ? AND o.user_id = ?";
$order_stmt = mysqli_prepare($conn, $order_sql);
mysqli_stmt_bind_param($order_stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($order_stmt);
$order_result = mysqli_stmt_get_result($order_stmt);

if (mysqli_num_rows($order_result) == 0) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Order not found or you don't have permission to view it.</div></div>";
    include 'includes/footer.php';
    exit();
}

$order = mysqli_fetch_assoc($order_result);

// Get order items
$items_sql = "SELECT oi.*, b.title, b.author, b.price, b.image_path as image 
              FROM order_items oi 
              JOIN books b ON oi.book_id = b.book_id 
              WHERE oi.order_id = ?";
$items_stmt = mysqli_prepare($conn, $items_sql);
mysqli_stmt_bind_param($items_stmt, "i", $order_id);
mysqli_stmt_execute($items_stmt);
$items_result = mysqli_stmt_get_result($items_stmt);
?>

<div class="container mt-4">
    <a href="orders.php" class="btn btn-secondary mb-3">← Back to Orders</a>
    
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Order Details #<?php echo $order['order_id']; ?></h4>
        </div>
        <div class="card-body">
            <!-- Order Summary -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Order Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Order Date:</th>
                            <td><?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge bg-<?php 
                                    switch($order['status']) {
                                        case 'pending': echo 'warning'; break;
                                        case 'confirmed': echo 'info'; break;
                                        case 'shipped': echo 'primary'; break;
                                        case 'delivered': echo 'success'; break;
                                        default: echo 'secondary';
                                    }
                                ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Payment Method:</th>
                            <td><?php echo $order['payment_method'] === 'cash' ? 'Cash on Delivery' : ucfirst($order['payment_method']); ?></td>
                        </tr>
                        <tr>
                            <th>Total Amount:</th>
                            <td class="fw-bold">RM <?php echo number_format($order['total_amount'], 2); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Shipping Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Name:</th>
                            <td><?php echo htmlspecialchars($order['username']); ?></td> <!-- CHANGED HERE -->
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td><?php echo htmlspecialchars($order['email']); ?></td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td><?php echo htmlspecialchars($order['phone']); ?></td>
                        </tr>
                        <tr>
                            <th>Address:</th>
                            <td><?php echo nl2br(htmlspecialchars($order['address'])); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Order Items -->
            <h5>Order Items</h5>
            <?php if (mysqli_num_rows($items_result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Title</th>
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
                                    <td>
                                        <?php if (!empty($item['image'])): ?>
                                            <img src="images/books/<?php echo $item['image']; ?>" 
                                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                                 style="width: 60px; height: 80px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="text-center" style="width: 60px; height: 80px; background: #eee; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-book fa-2x text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                                    <td><?php echo htmlspecialchars($item['author']); ?></td>
                                    <td>RM <?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>RM <?php echo number_format($subtotal, 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                            <tr class="table-active">
                                <td colspan="5" class="text-end fw-bold">Total:</td>
                                <td class="fw-bold">RM <?php echo number_format($total, 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">No items found for this order.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>