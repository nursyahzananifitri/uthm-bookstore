<?php
include 'includes/config.php';
include 'includes/header.php';

// Initialize variables
$username = $email = $full_name = $pen_name = $bank_account = $bank_name = '';
$error = '';
$user_type = 'customer'; // Default

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $user_type = $_POST['user_type'] ?? 'customer'; //FIXED: Added default
    
    // Author-specific fields
    if ($user_type == 'author') {
        $full_name = trim($_POST['full_name'] ?? '');
        $pen_name = trim($_POST['pen_name'] ?? '');
        $bank_account = trim($_POST['bank_account'] ?? '');
        $bank_name = trim($_POST['bank_name'] ?? '');
    }
    
    // Staff/Admin validation - ONLY REGISTRATION KEY CHECK
    if ($user_type == 'staff' || $user_type == 'admin') {
        $registration_key = trim($_POST['registration_key'] ?? '');
        
        // Check registration key for staff/admin
        $valid_keys = [
            'staff' => 'STAFF_REG_KEY_2024', // Change this to a secure key
            'admin' => 'ADMIN_REG_KEY_2024'  // Change this to a secure key
        ];
        
        if ($registration_key !== $valid_keys[$user_type]) {
            $error = "Invalid registration key for " . ucfirst($user_type) . "!";
        }
    }
    
    // Basic validation
    if (empty($error)) {
        if (empty($username) || empty($email) || empty($password)) {
            $error = "All fields are required!";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match!";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long!";
        } elseif ($user_type == 'author' && empty($full_name)) {
            $error = "Full name is required for authors!";
        } elseif (!in_array($user_type, ['customer', 'author', 'staff', 'admin'])) {
            $error = "Invalid user type selected!";
        } else {
            // Check if username or email already exists
            $check_sql = "SELECT user_id FROM users WHERE username = ? OR email = ?";
            $check_stmt = mysqli_prepare($conn, $check_sql);
            mysqli_stmt_bind_param($check_stmt, "ss", $username, $email);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if (mysqli_stmt_num_rows($check_stmt) > 0) {
                $error = "Username or email already exists!";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Prepare SQL based on user type
                switch ($user_type) {
                    case 'author':
                        // Insert author with additional fields
                        $insert_sql = "INSERT INTO users (username, email, password, role, full_name, pen_name, bank_account, bank_name, created_at) 
                                       VALUES (?, ?, ?, 'author', ?, ?, ?, ?, NOW())";
                        $insert_stmt = mysqli_prepare($conn, $insert_sql);
                        mysqli_stmt_bind_param($insert_stmt, "sssssss", $username, $email, $hashed_password, $full_name, $pen_name, $bank_account, $bank_name);
                        break;
                        
                    case 'staff':
                        // Insert staff
                        $insert_sql = "INSERT INTO users (username, email, password, role, created_at) 
                                       VALUES (?, ?, ?, 'staff', NOW())";
                        $insert_stmt = mysqli_prepare($conn, $insert_sql);
                        mysqli_stmt_bind_param($insert_stmt, "ssss", $username, $email, $hashed_password);
                        break;
                        
                    case 'admin':
                        // Insert admin
                        $insert_sql = "INSERT INTO users (username, email, password, role, created_at) 
                                       VALUES (?, ?, ?, 'admin', NOW())";
                        $insert_stmt = mysqli_prepare($conn, $insert_sql);
                        mysqli_stmt_bind_param($insert_stmt, "ssss", $username, $email, $hashed_password);
                        break;
                        
                    default: // customer
                        // Insert regular customer
                        $insert_sql = "INSERT INTO users (username, email, password, role, created_at) 
                                       VALUES (?, ?, ?, 'customer', NOW())";
                        $insert_stmt = mysqli_prepare($conn, $insert_sql);
                        mysqli_stmt_bind_param($insert_stmt, "ssss", $username, $email, $hashed_password);
                        break;
                }
                
                if (mysqli_stmt_execute($insert_stmt)) {
                     // SIMPLE: Just redirect to login with success message
                    if ($user_type == 'staff' || $user_type == 'admin') {
                        header("Location: login.php?registration=success&type=" . $user_type);
                    }
                    exit();
                } else {
                    $error = "Registration failed! Please try again.";
                }
            }
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Account Type Selection Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">📝 Choose Account Type</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="user_type" id="customer" value="customer" 
                                       <?php echo ($user_type == 'customer') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="customer">
                                    <h5>👤 Customer Account</h5>
                                    <p class="text-muted mb-0">Browse and purchase books from our catalog.</p>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="user_type" id="author" value="author"
                                       <?php echo ($user_type == 'author') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="author">
                                    <h5>✍️ Author Account</h5>
                                    <p class="text-muted mb-0">Submit your books for publication and earn royalties.</p>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="user_type" id="staff" value="staff"
                                       <?php echo ($user_type == 'staff') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="staff">
                                    <h5>👔 Staff Account</h5>
                                    <p class="text-muted mb-0">Manage orders, inventory, and customer support.</p>
                                    <small class="text-danger">Requires registration key</small>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="user_type" id="admin" value="admin"
                                       <?php echo ($user_type == 'admin') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="admin">
                                    <h5>👑 Admin Account</h5>
                                    <p class="text-muted mb-0">Full system access and management capabilities.</p>
                                    <small class="text-danger">Requires admin registration key</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Create Account</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" id="registrationForm">
                        <!-- Author Information Section (Hidden by default) -->
                        <div id="authorFields" style="display: none;">
                            <div class="card mb-4 border-info">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">✍️ Author Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <p><strong>Important:</strong> As an author, you'll be able to submit books for publication and receive royalty payments.</p>
                                        <p class="mb-0">Please provide accurate bank details for royalty payments.</p>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Full Name (as on IC) *</label>
                                                <input type="text" class="form-control" name="full_name" 
                                                       value="<?php echo htmlspecialchars($full_name); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Pen Name (Optional)</label>
                                                <input type="text" class="form-control" name="pen_name" 
                                                       value="<?php echo htmlspecialchars($pen_name); ?>"
                                                       placeholder="If different from real name">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Bank Account Number *</label>
                                                <input type="text" class="form-control" name="bank_account" 
                                                       value="<?php echo htmlspecialchars($bank_account); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Bank Name *</label>
                                                <input type="text" class="form-control" name="bank_name" 
                                                       value="<?php echo htmlspecialchars($bank_name); ?>"
                                                       placeholder="e.g., Maybank, CIMB, Bank Islam">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-warning">
                                        <small>
                                            <strong>Note:</strong> By registering as an author, you agree to our 
                                            <a href="#" class="alert-link">terms and conditions</a> regarding content 
                                            submission and royalty payments. After registration, you'll receive a 
                                            confirmation email with further instructions.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Staff/Admin Registration Key Section (Hidden by default) -->
                        <div id="staffAdminFields" style="display: none;">
                            <div class="card mb-4 border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0">🔑 Staff/Admin Registration Key</h5>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-warning">
                                        <p><strong>Important:</strong> Staff and Admin accounts require a registration key for security.</p>
                                        <p class="mb-0">Please obtain the key from your system administrator.</p>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Registration Key *</label>
                                        <input type="password" class="form-control" name="registration_key" 
                                               placeholder="Enter the registration key">
                                        <div class="form-text">
                                            <span id="keyHint"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Common Registration Fields -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Username *</label>
                                    <input type="text" class="form-control" name="username" 
                                           value="<?php echo htmlspecialchars($username); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?php echo htmlspecialchars($email); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Password *</label>
                                    <input type="password" class="form-control" name="password" minlength="6" required>
                                    <div class="form-text">Must be at least 6 characters long.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password *</label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Create Account</button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript to show/hide fields -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const customerRadio = document.getElementById('customer');
    const authorRadio = document.getElementById('author');
    const staffRadio = document.getElementById('staff');
    const adminRadio = document.getElementById('admin');
    const authorFields = document.getElementById('authorFields');
    const staffAdminFields = document.getElementById('staffAdminFields');
    const keyHint = document.getElementById('keyHint');
    const registrationKeyInput = document.querySelector('[name="registration_key"]');
    
    function toggleFields() {
        if (authorRadio.checked) {
            authorFields.style.display = 'block';
            staffAdminFields.style.display = 'none';
            
            // Make author fields required
            document.querySelector('[name="full_name"]').required = true;
            document.querySelector('[name="bank_account"]').required = true;
            document.querySelector('[name="bank_name"]').required = true;
            
            // Remove required from registration key
            registrationKeyInput.required = false;
        } else if (staffRadio.checked || adminRadio.checked) {
            authorFields.style.display = 'none';
            staffAdminFields.style.display = 'block';
            
            // Remove required from author fields
            document.querySelector('[name="full_name"]').required = false;
            document.querySelector('[name="bank_account"]').required = false;
            document.querySelector('[name="bank_name"]').required = false;
            
            // Make registration key required
            registrationKeyInput.required = true;
            
            // Show key hint
            if (staffRadio.checked) {
                keyHint.textContent = "Staff registration key required";
            } else {
                keyHint.textContent = "Admin registration key required";
            }
        } else {
            // Customer selected
            authorFields.style.display = 'none';
            staffAdminFields.style.display = 'none';
            
            // Remove required from all special fields
            document.querySelector('[name="full_name"]').required = false;
            document.querySelector('[name="bank_account"]').required = false;
            document.querySelector('[name="bank_name"]').required = false;
            registrationKeyInput.required = false;
        }
    }
    
    // Initial check
    toggleFields();
    
    // Add event listeners
    customerRadio.addEventListener('change', toggleFields);
    authorRadio.addEventListener('change', toggleFields);
    staffRadio.addEventListener('change', toggleFields);
    adminRadio.addEventListener('change', toggleFields);
    
    // Clear registration key when switching to non-staff/admin
    customerRadio.addEventListener('change', function() {
        registrationKeyInput.value = '';
    });
    authorRadio.addEventListener('change', function() {
        registrationKeyInput.value = '';
    });
});
</script>

<?php include 'includes/footer.php'; ?>