<?php
// patient/register.php
require_once '../config.php';
$page_title = 'Patient Registration';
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
    $dob = $_POST['dob'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'All fields are required';
    } elseif ($password != $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $conn = getDB();
        
        // Check if email already exists
        $check = $conn->query("SELECT id FROM patients WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $error = 'Email already registered';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO patients (name, email, phone, address, city, dob, password) 
                    VALUES ('$name', '$email', '$phone', '$address', '$city', '$dob', '$hashed_password')";
            
            if ($conn->query($sql)) {
                $success = 'Registration successful! You can now login.';
                // Clear form
                $_POST = array();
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
            <i class="bi bi-person-plus" style="font-size: 60px; color: var(--primary-color);"></i>
            <h2 class="mt-3">Patient Registration</h2>
            <p class="text-muted">Create your account to book appointments</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <a href="login.php" class="alert-link">Login here</a>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $_POST['name'] ?? ''; ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" value="<?php echo $_POST['phone'] ?? ''; ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="<?php echo $_POST['dob'] ?? ''; ?>">
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?php echo $_POST['address'] ?? ''; ?></textarea>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="<?php echo $_POST['city'] ?? ''; ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                
                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" required>
                        <label class="form-check-label">
                            I agree to the <a href="#">Terms and Conditions</a>
                        </label>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-person-plus"></i> Register
            </button>
            
            <div class="text-center mt-4">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>