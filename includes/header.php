<?php
//session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerbit UTHM Bookstore</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background-image: url('assets/images/penerbit_uthm.png');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        min-height: 100vh;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.5);
        z-index: -1;
    }

    .container {
        background-color: rgba(255, 255, 255, 0.0);
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
    }
    </style>

</head>
<body>
    <!-- SIMPLE HEADER - ALL LINKS VISIBLE -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow" style="background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); border-bottom: 3px solid rgba(255, 255, 255, 0.2);">
        <div class="container-fluid">
            <!-- BRAND -->
            <a class="navbar-brand" href="index.php">📚 Penerbit UTHM</a>
            <?php //echo $_SESSION['role']; ?>
            <!-- NAVIGATION LINKS - ALWAYS VISIBLE -->
            <div class="navbar-nav flex-row">
                <!-- COMMON LINKS (Everyone sees these) -->
                <a class="nav-link px-3" href="/uthm-bookstore/index.php">🏠 Home</a>
                <a class="nav-link px-3" href="/uthm-bookstore/catalog.php">📖 Catalog</a>
                <a class="nav-link px-3" href="/uthm-bookstore/cart.php">🛒 Cart 
                    <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="badge bg-danger"><?php echo count($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                
                <!-- CUSTOMER LINKS (Only when logged in as customer) -->
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
                    <a class="nav-link px-3" href="orders.php">📦 My Orders</a>
                <?php endif; ?>
                
                <!-- STAFF LINKS (Staff only) -->
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'staff'): ?>
                    <a class="nav-link px-3" href="/uthm-bookstore/staff/books.php">📚 Manage Books</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/staff/categories.php">📂 Categories</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/staff/orders.php">📊 View Orders</a>
                <?php endif; ?>
                
                <!-- ADMIN LINKS (Admin only) -->
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin'): ?>
                    <a class="nav-link px-3" href="/uthm-bookstore/admin/dashboard.php">📈 Dashboard</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/admin/books.php">📚 All Books</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/admin/categories.php">📂 All Categories</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/admin/manage_orders.php">📦 All Orders</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/admin/users.php">👥 All Users</a>
                <?php endif; ?>
                
                <!-- AUTHOR LINKS (Author only) -->
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'author'): ?>
                    <a class="nav-link px-3" href="/uthm-bookstore/author/dashboard.php">✍️ Dashboard</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/author/mybooks.php">📖 My Books</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/author/earnings.php">💰 Earnings</a>
                <?php endif; ?>
                
                <!-- AUTH LINKS (Login/Logout) -->
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="nav-link px-3">👋 <?php echo $_SESSION['username']; ?> 
                        <small>(<?php echo $_SESSION['role']; ?>)</small>
                    </span>
                    <a class="nav-link px-3 text-danger" href="/uthm-bookstore/logout.php">🚪 Logout</a>
                <?php else: ?>
                    <a class="nav-link px-3" href="/uthm-bookstore/login.php">🔑 Login</a>
                    <a class="nav-link px-3" href="/uthm-bookstore/register.php">📝 Register</a>
                <?php endif; ?>

                <!-- REGISTRATION MESSAGES -->
                <?php if (isset($_GET['registration']) && $_GET['registration'] == 'pending'): ?>
                    <div class="alert alert-warning">
                        <h5>⏳ Registration Pending Approval</h5>
                        <?php if (isset($_GET['type']) && ($_GET['type'] == 'staff' || $_GET['type'] == 'admin')): ?>
                            <p>Your <?php echo htmlspecialchars($_GET['type']); ?> account registration is pending admin approval.</p>
                            <p class="mb-0">You will be able to login once an administrator approves your account.</p>
                        <?php endif; ?>
                    </div>
                <?php elseif (isset($_GET['registration']) && $_GET['registration'] == 'success'): ?>
                    <div class="alert alert-success">
                        <h5>✅ Registration Successful!</h5>
                        <?php if (isset($_GET['type']) && $_GET['type'] == 'author'): ?>
                            <p>Welcome author! You can now login and start submitting your books.</p>
                            <p class="mb-0">✍️ Happy writing!</p>
                        <?php else: ?>
                            <p>Welcome to Penerbit UTHM Bookstore! Please login to continue.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>