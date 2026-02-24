<?php
// admin/login.php
require_once '../config.php';
$page_title = 'Admin Login';
include '../header.php';
include '../navbar.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Default admin credentials (change in production)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = 'Administrator';
        $_SESSION['user_type'] = 'admin';
        $_SESSION['user_email'] = 'admin@covidbooking.com';
        
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Invalid credentials';
    }
}
?>

<div class="container py-5">
    <div class="form-container">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock" style="font-size: 60px; color: var(--primary-color);"></i>
            <h2 class="mt-3">Admin Login</h2>
            <p class="text-muted">Secure access for administrators only</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control form-control-lg" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>