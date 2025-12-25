<?php
include 'includes/config.php';
include 'includes/header.php';

// If user is already logged in, redirect to appropriate page
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header("Location: admin/dashboard.php");
            break;
        case 'staff':
            header("Location: staff/dashboard.php");
            break;
        case 'author':
            header("Location: author/dashboard.php");
            break;
        default: //customer
            header("Location: index.php");
    }
    exit();
}

$error = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password!";
    } else {
        // Check user credentials - REMOVED 'status' FROM SELECT
        $sql = "SELECT user_id, username, password, role FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // REMOVED ALL STATUS CHECKS - NO APPROVAL NEEDED
            if (password_verify($password, $user['password'])) {
                // Login successful - set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role']; // 'customer', 'author', 'staff', or 'admin'
                
                // Redirect based on role
                switch ($user['role']) {
                    case 'admin':
                        header("Location: admin/dashboard.php");
                        break;
                    case 'staff':
                        header("Location: staff/dashboard.php");
                        break;
                    case 'author':
                        header("Location: author/dashboard.php");
                        break;
                    default: // customer
                        header("Location: index.php");
                        break;
                }
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Login to Your Account</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['registration']) && $_GET['registration'] == 'success'): ?>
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
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required 
                                value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="register.php">Register here</a></p>
                    </div>
                    
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6>Test Accounts:</h6>
                        <p class="mb-1"><strong>Admin:</strong> admin / admin123</p>
                        <p class="mb-0"><strong>User:</strong> Register a new account</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>