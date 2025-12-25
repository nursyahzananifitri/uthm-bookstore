<?php
include 'includes/config.php';
include 'includes/header.php';

// Start the cart session if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if (isset($_GET['action'])) {
    $book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($_GET['action'] == 'add' && $book_id > 0) {
        // Add item to cart
        addToCart($book_id);
    } elseif ($_GET['action'] == 'remove' && $book_id > 0) {
        // Remove item from cart
        removeFromCart($book_id);
    } elseif ($_GET['action'] == 'update') {
        // Update quantities
        updateCartQuantities();
    } elseif ($_GET['action'] == 'clear') {
        // Clear entire cart
        $_SESSION['cart'] = [];
    }
    
    // Redirect to avoid form resubmission
    header("Location: cart.php");
    exit();
}

// Function to add item to cart
function addToCart($book_id) {
    global $conn;
    
    // Get book details from database
    $sql = "SELECT * FROM books WHERE book_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $book = mysqli_fetch_assoc($result);
    
    if ($book) {
        // Check if book already in cart
        if (isset($_SESSION['cart'][$book_id])) {
            // Increase quantity
            $_SESSION['cart'][$book_id]['quantity'] += 1;
        } else {
            // Add new item to cart
            $_SESSION['cart'][$book_id] = [
                'title' => $book['title'],
                'author' => $book['author'],
                'price' => $book['price'],
                'quantity' => 1,
                'image_path' => $book['image_path']
            ];
        }
    }
}

// Function to remove item from cart
function removeFromCart($book_id) {
    if (isset($_SESSION['cart'][$book_id])) {
        unset($_SESSION['cart'][$book_id]);
    }
}

// Function to update quantities
function updateCartQuantities() {
    foreach ($_POST['quantity'] as $book_id => $quantity) {
        $book_id = intval($book_id);
        $quantity = intval($quantity);
        
        if ($quantity <= 0) {
            // Remove if quantity is 0 or less
            unset($_SESSION['cart'][$book_id]);
        } else {
            // Update quantity
            $_SESSION['cart'][$book_id]['quantity'] = $quantity;
        }
    }
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<div class="container mt-4">
    <h1>🛒 Shopping Cart</h1>
    
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="alert alert-info">
            <h4>Your cart is empty</h4>
            <p>Browse our <a href="catalog.php">book catalog</a> to add items to your cart.</p>
        </div>
    <?php else: ?>
        <form method="POST" action="cart.php?action=update">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $book_id => $item): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['title']); ?></strong><br>
                                    <small>by <?php echo htmlspecialchars($item['author']); ?></small>
                                </td>
                                <td>RM <?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $book_id; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" min="1" 
                                           class="form-control" style="width: 80px;">
                                </td>
                                <td>RM <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <a href="cart.php?action=remove&id=<?php echo $book_id; ?>" 
                                       class="btn btn-danger btn-sm">Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <h4>Cart Total: RM <?php echo number_format($total, 2); ?></h4>
                </div>
                <div class="col-md-6 text-end">
                    <button type="submit" class="btn btn-primary">Update Cart</button>
                    <a href="cart.php?action=clear" class="btn btn-warning">Clear Cart</a>
                    <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="catalog.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>