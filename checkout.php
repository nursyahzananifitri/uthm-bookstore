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

// Calculate total and prepare cart items
$total = 0;
$cart_items = [];
foreach ($_SESSION['cart'] as $book_id => $item) {
    // Fetch book details from database to get author_id
    $book_query = $db->query("SELECT b.*, u.username as author_name 
                              FROM books b 
                              LEFT JOIN users u ON b.author_id = u.user_id 
                              WHERE b.book_id = '$book_id'");
    $book_data = $book_query->fetch_assoc();
    
    // Add book data to cart items
    $item['author_id'] = $book_data['author_id'] ?? null;
    $item['author_name'] = $book_data['author_name'] ?? 'UTHM Publisher';
    $cart_items[$book_id] = $item;
    
    // Calculate total
    $total += $item['price'] * $item['quantity'];
}

// Store cart items in session for processing
$_SESSION['checkout_cart'] = $cart_items;
?>

<div class="container mt-4">
    <h1>💰 Checkout</h1>
    
    <div class="row">
        <!-- Order Summary -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $book_id => $item): ?>
                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-8">
                                        <strong><?php echo htmlspecialchars($item['title']); ?></strong><br>
                                        <small class="text-muted">
                                            Author: <?php echo htmlspecialchars($item['author_name']); ?>
                                        </small><br>
                                        <small>Quantity: <?php echo $item['quantity']; ?></small>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div>RM <?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                                        <small class="text-muted">
                                            RM <?php echo number_format($item['price'], 2); ?> each
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Total Amount:</h5>
                        <h4 class="text-success">RM <?php echo number_format($total, 2); ?></h4>
                    </div>
                    
                    <!-- Royalty Notice -->
                    <div class="alert alert-info mt-3">
                        <small>
                            <i class="bi bi-info-circle"></i> 
                            <strong>Note for Authors:</strong> When customers buy your books, you'll earn 
                            15% royalty on each sale. Royalties are calculated monthly and paid by the 15th 
                            of the following month.
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Checkout Form -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h5>Shipping Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="process_order.php">
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" 
                                   value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address *</label>
                            <textarea class="form-control" name="address" rows="3" required 
                                      placeholder="Street, City, Postcode, State"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Payment Method *</label>
                            <select class="form-select" name="payment_method" required>
                                <option value="">Select payment method</option>
                                <option value="cod">Cash on Delivery</option>
                                <option value="card_sim">Credit/Debit Card (Simulation)</option>
                                <option value="online_banking">Online Banking (Simulation)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Special Instructions (Optional)</label>
                            <textarea class="form-control" name="notes" rows="2" 
                                      placeholder="e.g., Leave at guard house"></textarea>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Place Order
                            </button>
                            <a href="cart.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Cart
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Order Summary Side Card -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6><i class="bi bi-shield-check"></i> Secure Checkout</h6>
                    <small class="text-muted d-block">
                        <i class="bi bi-lock"></i> Your payment information is secure
                    </small>
                    <small class="text-muted d-block">
                        <i class="bi bi-truck"></i> Free shipping for orders over RM 50
                    </small>
                    <small class="text-muted d-block">
                        <i class="bi bi-arrow-counterclockwise"></i> 7-day return policy
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>