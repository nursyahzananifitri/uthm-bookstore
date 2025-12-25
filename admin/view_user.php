<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = intval($_GET['id']);
$sql = "SELECT * FROM users WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: users.php");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <h1>👤 User Details</h1>
    
    <div class="card">
        <div class="card-body">
            <h4><?php echo htmlspecialchars($user['username']); ?></h4>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <p>Role: <span class="badge bg-primary"><?php echo $user['role']; ?></span></p>
            <p>Joined: <?php echo date('M j, Y', strtotime($user['created_at'])); ?></p>
            <a href="users.php" class="btn btn-primary">← Back to Users</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>