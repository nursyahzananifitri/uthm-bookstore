<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
?>

<div class="container mt-4">
    <h1>Manage Orders</h1>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Orders</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                Order management system will be implemented after the shopping cart is complete.
            </div>
            <p>This section will display:</p>
            <ul>
                <li>Customer orders</li>
                <li>Order status management</li>
                <li>Order details</li>
                <li>Payment status tracking</li>
            </ul>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>