<?php
// navbar.php
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top navbar-custom">
    <div class="container">
        <a class="navbar-brand brand-text" href="<?php echo SITE_URL; ?>index.php">
            <i class="bi bi-shield-plus"></i> COVID<span style="color:#333;">Booking</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>hospitals.php">Hospitals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>vaccination.php">Vaccination</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>covid-test.php">COVID Test</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>contact.php">Contact</a>
                </li>
                
                <?php if(isset($_SESSION['user_type'])): ?>
                    <!-- Logged in user menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> 
                            <?php echo $_SESSION['user_name'] ?? 'Account'; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL . $_SESSION['user_type']; ?>/dashboard.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL . $_SESSION['user_type']; ?>/profile.php">
                                <i class="bi bi-person"></i> Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Not logged in - show login dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn-login" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> Login / Register
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Login as</h6></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>patient/login.php">
                                <i class="bi bi-person"></i> Patient Login
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>hospital/login.php">
                                <i class="bi bi-hospital"></i> Hospital Login
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/login.php">
                                <i class="bi bi-shield-lock"></i> Admin Login
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">New User?</h6></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>patient/register.php">
                                <i class="bi bi-person-plus"></i> Register as Patient
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>hospital/register.php">
                                <i class="bi bi-building-plus"></i> Register as Hospital
                            </a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>