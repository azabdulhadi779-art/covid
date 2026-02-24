<?php
// hospital/register.php
require_once '../config.php';
$page_title = 'Hospital Registration';
include '../header.php';
include '../navbar.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string(getDB(), $_POST['name']);
    $email = mysqli_real_escape_string(getDB(), $_POST['email']);
    $phone = mysqli_real_escape_string(getDB(), $_POST['phone']);
    $address = mysqli_real_escape_string(getDB(), $_POST['address']);
    $city = mysqli_real_escape_string(getDB(), $_POST['city']);
    $license_no = mysqli_real_escape_string(getDB(), $_POST['license_no']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'All fields are required';
    } elseif ($password != $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $conn = getDB();
        
        // Check if email already exists
        $check = $conn->query("SELECT id FROM hospitals WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $error = 'Email already registered';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO hospitals (name, email, phone, address, city, license_no, password, status) 
                    VALUES ('$name', '$email', '$phone', '$address', '$city', '$license_no', '$hashed_password', 'pending')";
            
            if ($conn->query($sql)) {
                $success = 'Registration successful! Your account is pending admin approval.';
            } else {
                $error = 'Registration failed: ' . $conn->error;
            }
        }
    }
}
?>

<div class="container py-5">
    <div class="form-container" style="max-width: 700px;">
        <div class="text-center mb-4">
            <i class="bi bi-hospital" style="font-size: 60px; color: var(--primary-color);"></i>
            <h2 class="mt-3">Hospital Registration</h2>
            <p class="text-muted">Register your hospital to join our network</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Hospital Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">License Number</label>
                    <input type="text" name="license_no" class="form-control" required>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2" required></textarea>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-building-add"></i> Register Hospital
            </button>
            
            <div class="text-center mt-4">
                <p>Already registered? <a href="login.php">Login here</a></p>
            </div>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>