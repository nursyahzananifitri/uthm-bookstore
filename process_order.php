<?php
include 'includes/config.php';
include 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Process the order when form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $full_name = trim($_POST['full_name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $payment_method = $_POST['payment_method'];
    
    // Calculate total
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // 1. Insert into orders table
        $order_sql = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, order_date) 
                      VALUES (?, ?, ?, ?, NOW())";
        $order_stmt = mysqli_prepare($conn, $order_sql);
        mysqli_stmt_bind_param($order_stmt, "idss", $user_id, $total_amount, $address, $payment_method);
        mysqli_stmt_execute($order_stmt);
        
        // Get the new order ID
        $order_id = mysqli_insert_id($conn);
        
        // 2. Insert order items
        $item_sql = "INSERT INTO order_items (order_id, book_id, quantity, unit_price) 
                     VALUES (?, ?, ?, ?)";
        $item_stmt = mysqli_prepare($conn, $item_sql);
        
        foreach ($_SESSION['cart'] as $book_id => $item) {
            mysqli_stmt_bind_param($item_stmt, "iiid", $order_id, $book_id, $item['quantity'], $item['price']);
            mysqli_stmt_execute($item_stmt);
            
            // 3. Update book stock
            $update_sql = "UPDATE books SET stock_quantity = stock_quantity - ? WHERE book_id = ?";
            $update_stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "ii", $item['quantity'], $book_id);
            mysqli_stmt_execute($update_stmt);
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Clear the cart
        $_SESSION['cart'] = [];
        
        // Show success message
        $success = true;
        $order_number = $order_id;
        
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        $error = "Order failed: " . $e->getMessage();
    }
}
?>

<div class="container mt-4">
    <?php if (isset($success) && $success): ?>
        <div class="alert alert-success text-center">
            <h1>🎉 Order Successful!</h1>
            <p class="lead">Thank you for your purchase, <?php echo htmlspecialchars($full_name); ?>!</p>
            
            <div class="card mt-4">
                <div class="card-body">
                    <h5>Order Details</h5>
                    <p><strong>Order Number:</strong> #<?php echo $order_number; ?></p>
                    <p><strong>Total Amount:</strong> RM <?php echo number_format($total_amount, 2); ?></p>
                    <p><strong>Payment Method:</strong> 
                        <?php echo $payment_method == 'cash' ? 'Cash on Delivery' : 'Credit/Debit Card'; ?>
                    </p>
                    <p><strong>Shipping Address:</strong><br><?php echo nl2br(htmlspecialchars($address)); ?></p>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="catalog.php" class="btn btn-primary">Continue Shopping</a>
                <a href="orders.php" class="btn btn-success">View My Orders</a>
            </div>
        </div>
        
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger">
            <h4>Order Failed</h4>
            <p><?php echo $error; ?></p>
            <a href="checkout.php" class="btn btn-warning">Try Again</a>
        </div>
        
    <?php else: ?>
        <!-- Show processing message -->
        <div class="alert alert-info text-center">
            <h4>Processing your order...</h4>
            <p>Please wait while we confirm your purchase.</p>
        </div>
        
        <?php
        // Auto-submit form if not already processed
        echo '<script>document.addEventListener("DOMContentLoaded", function() { document.forms[0].submit(); });</script>';
        ?>
        
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>