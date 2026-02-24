<?php
// index.php - COVID-19 Booking System (Single File Version)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COVID-19 Test & Vaccination Booking System</title>
    
    <!-- Bootstrap 5 CSS - CDN se direct -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
        }
        
        /* Navbar Styling */
        .navbar-custom {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-size: 28px;
            font-weight: 700;
            color: white !important;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 32px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            margin: 0 10px;
            padding: 8px 15px !important;
            border-radius: 50px;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.2);
            color: white !important;
        }
        
        .nav-link.active {
            background: white;
            color: #0d6efd !important;
        }
        
        .login-btn {
            background: white;
            color: #0d6efd !important;
            padding: 8px 25px !important;
            border-radius: 50px;
            font-weight: 600;
        }
        
        .login-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        
        .hero-title {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.95;
        }
        
        .hero-btn {
            padding: 15px 35px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 50px;
            margin-right: 15px;
            transition: all 0.3s;
        }
        
        .hero-btn-light {
            background: white;
            color: #0d6efd;
        }
        
        .hero-btn-light:hover {
            background: #f8f9fa;
            color: #0b5ed7;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .hero-btn-outline {
            border: 2px solid white;
            color: white;
        }
        
        .hero-btn-outline:hover {
            background: white;
            color: #0d6efd;
            transform: translateY(-3px);
        }
        
        /* Stats Cards */
        .stats-section {
            padding: 50px 0;
            margin-top: -80px;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border-bottom: 5px solid transparent;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            border-bottom-color: #0d6efd;
        }
        
        .stat-icon {
            font-size: 48px;
            color: #0d6efd;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 42px;
            font-weight: 800;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 18px;
            color: #666;
            font-weight: 500;
        }
        
        /* Section Titles */
        .section-title {
            text-align: center;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }
        
        .section-subtitle {
            text-align: center;
            font-size: 18px;
            color: #666;
            margin-bottom: 50px;
        }
        
        /* Module Cards */
        .module-card {
            background: white;
            border-radius: 25px;
            padding: 35px 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            height: 100%;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .module-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0d6efd, #6610f2);
        }
        
        .module-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.15);
        }
        
        .module-icon {
            width: 100px;
            height: 100px;
            line-height: 100px;
            text-align: center;
            border-radius: 50%;
            font-size: 48px;
            margin: 0 auto 25px;
        }
        
        .icon-patient {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
        }
        
        .icon-hospital {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: #2e7d32;
        }
        
        .icon-admin {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #f57c00;
        }
        
        .module-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .feature-list li {
            margin-bottom: 12px;
            font-size: 16px;
            color: #555;
        }
        
        .feature-list i {
            color: #28a745;
            margin-right: 10px;
            font-weight: bold;
        }
        
        .module-btn {
            width: 100%;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 15px;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7, #6610f2);
            color: white;
            padding: 80px 0;
            margin: 50px 0 0;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .cta-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
        }
        
        .cta-text {
            font-size: 20px;
            margin-bottom: 35px;
            opacity: 0.95;
            position: relative;
        }
        
        .cta-btn {
            padding: 15px 40px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 50px;
            margin: 0 10px;
            position: relative;
        }
        
        .cta-btn-light {
            background: white;
            color: #0d6efd;
        }
        
        .cta-btn-outline {
            border: 2px solid white;
            color: white;
        }
        
        .cta-btn-light:hover {
            background: #f8f9fa;
            transform: translateY(-3px);
        }
        
        .cta-btn-outline:hover {
            background: white;
            color: #0d6efd;
        }
        
        /* Footer */
        .footer {
            background: #1e2a3a;
            color: #b0c4de;
            padding: 60px 0 30px;
        }
        
        .footer h5 {
            color: white;
            font-size: 20px;
            margin-bottom: 25px;
            font-weight: 600;
        }
        
        .footer a {
            color: #b0c4de;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links i {
            margin-right: 10px;
            color: #0d6efd;
        }
        
        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 10px;
            font-size: 18px;
        }
        
        .social-links a:hover {
            background: #0d6efd;
            color: white;
            padding-left: 0;
        }
        
        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #8a9db0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }
            .hero-section {
                text-align: center;
                padding: 60px 0;
            }
            .hero-btn {
                display: block;
                margin: 10px 0;
            }
            .section-title {
                font-size: 32px;
            }
            .cta-title {
                font-size: 32px;
            }
            .cta-btn {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-shield-plus"></i>
            COVID<span style="font-weight:300;">Booking</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./hospital/register.php">Hospitals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./patient/register.php">Vaccination</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#testing">COVID Test</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link login-btn" href="./admin/login.php">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title">
                    Online COVID-19 Test & Vaccination Booking System
                </h1>
                <p class="hero-subtitle">
                    Connect with hospitals, book appointments, track your vaccination history and COVID test results all in one place.
                </p>
                <div class="mt-4">
                    <a href="./patient/register.php" class="btn hero-btn hero-btn-light">
                        <i class="bi bi-calendar-check"></i> Book Vaccination
                    </a>
                    <a href="book-appointment.php" class="btn hero-btn hero-btn-outline">
                        <i class="bi bi-flask"></i> Book COVID Test
                    </a>
                </div>
                <p class="mt-4">
                    <small>Already registered? <a href="#" class="text-white fw-bold">Login here</a></small>
                </p>
            </div>
            <div class="col-lg-5 text-center">
                <i class="bi bi-shield-plus" style="font-size: 250px; color: rgba(255,255,255,0.2);"></i>
            </div>
        </div>
    </div>
</nav>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="bi bi-hospital stat-icon"></i>
                    <div class="stat-number">250+</div>
                    <div class="stat-label">Registered Hospitals</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="bi bi-people stat-icon"></i>
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Happy Patients</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="bi bi-shield-check stat-icon"></i>
                    <div class="stat-number">75K+</div>
                    <div class="stat-label">Vaccinations Done</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="bi bi-flask stat-icon"></i>
                    <div class="stat-number">35K+</div>
                    <div class="stat-label">Tests Completed</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modules Section -->
<section style="padding: 60px 0;">
    <div class="container">
        <h2 class="section-title">System Modules</h2>
        <p class="section-subtitle">Three-tier system for efficient management</p>
        
        <div class="row g-4">
            <!-- Patient Module -->
            <div class="col-lg-4">
                <div class="module-card">
                    <div class="module-icon icon-patient">
                        <i class="bi bi-person-heart"></i>
                    </div>
                    <h3 class="module-title">Patient Module</h3>
                    <ul class="feature-list">
                        <li><i class="bi bi-check-circle-fill"></i> Register & Login</li>
                        <li><i class="bi bi-check-circle-fill"></i> Search Hospitals</li>
                        <li><i class="bi bi-check-circle-fill"></i> Book Appointments</li>
                        <li><i class="bi bi-check-circle-fill"></i> View Test Results</li>
                        <li><i class="bi bi-check-circle-fill"></i> Track Vaccination History</li>
                        <li><i class="bi bi-check-circle-fill"></i> Manage Profile</li>
                    </ul>
                    <div class="text-center mt-4">
                        <a href="#" class="btn btn-primary module-btn">
                            <i class="bi bi-person-plus"></i> Register as Patient
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Hospital Module -->
            <div class="col-lg-4">
                <div class="module-card">
                    <div class="module-icon icon-hospital">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <h3 class="module-title">Hospital Module</h3>
                    <ul class="feature-list">
                        <li><i class="bi bi-check-circle-fill"></i> Register & Login</li>
                        <li><i class="bi bi-check-circle-fill"></i> Manage Patient Requests</li>
                        <li><i class="bi bi-check-circle-fill"></i> Update Test Results</li>
                        <li><i class="bi bi-check-circle-fill"></i> Update Vaccination Status</li>
                        <li><i class="bi bi-check-circle-fill"></i> View Patient Details</li>
                        <li><i class="bi bi-check-circle-fill"></i> Manage Appointments</li>
                    </ul>
                    <div class="text-center mt-4">
                        <a href="#" class="btn btn-success module-btn">
                            <i class="bi bi-building-add"></i> Register as Hospital
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Admin Module -->
            <div class="col-lg-4">
                <div class="module-card">
                    <div class="module-icon icon-admin">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h3 class="module-title">Admin Module</h3>
                    <ul class="feature-list">
                        <li><i class="bi bi-check-circle-fill"></i> Manage All Patients</li>
                        <li><i class="bi bi-check-circle-fill"></i> Approve Hospitals</li>
                        <li><i class="bi bi-check-circle-fill"></i> Generate Reports (XLS)</li>
                        <li><i class="bi bi-check-circle-fill"></i> Manage Vaccine Inventory</li>
                        <li><i class="bi bi-check-circle-fill"></i> View All Bookings</li>
                        <li><i class="bi bi-check-circle-fill"></i> Date-wise Reports</li>
                    </ul>
                    <div class="text-center mt-4">
                        <a href="#" class="btn btn-warning module-btn">
                            <i class="bi bi-shield"></i> Admin Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Simple 3-step process for booking</p>
        
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div style="width: 100px; height: 100px; line-height: 100px; border-radius: 50%; background: linear-gradient(135deg, #0d6efd, #6610f2); color: white; font-size: 40px; font-weight: bold; margin: 0 auto 20px;">
                    1
                </div>
                <h4>Register / Login</h4>
                <p class="text-muted">Create your account as patient or hospital</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div style="width: 100px; height: 100px; line-height: 100px; border-radius: 50%; background: linear-gradient(135deg, #0d6efd, #6610f2); color: white; font-size: 40px; font-weight: bold; margin: 0 auto 20px;">
                    2
                </div>
                <h4>Book Appointment</h4>
                <p class="text-muted">Search hospitals and book your slot</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div style="width: 100px; height: 100px; line-height: 100px; border-radius: 50%; background: linear-gradient(135deg, #0d6efd, #6610f2); color: white; font-size: 40px; font-weight: bold; margin: 0 auto 20px;">
                    3
                </div>
                <h4>Get Results</h4>
                <p class="text-muted">View test results and vaccination status online</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="cta-title">Ready to Get Vaccinated?</h2>
        <p class="cta-text">Join thousands of patients who have already booked their appointments</p>
        <div>
            <a href="#" class="btn cta-btn cta-btn-light">
                <i class="bi bi-person-plus"></i> Register Now
            </a>
            <a href="#" class="btn cta-btn cta-btn-outline">
                <i class="bi bi-hospital"></i> Find Hospitals
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h5>About COVIDBooking</h5>
                <p>Connecting patients with hospitals for seamless COVID-19 test and vaccination booking. Making healthcare accessible to everyone.</p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="#"><i class="bi bi-chevron-right"></i> About Us</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Hospitals</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Vaccination</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> COVID Test</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Contact Info</h5>
                <ul class="footer-links">
                    <li><i class="bi bi-geo-alt"></i> 123 Health Street, Medical City, MC 12345</li>
                    <li><i class="bi bi-telephone"></i> +91 98765 43210</li>
                    <li><i class="bi bi-envelope"></i> support@covidbooking.com</li>
                    <li><i class="bi bi-clock"></i> 24/7 Support Available</li>
                </ul>
            </div>
            <div class="col-lg-3 mb-4">
                <h5>Newsletter</h5>
                <p>Subscribe for updates on vaccination drives</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Your Email">
                    <button class="btn btn-primary" type="button">
                        <i class="bi bi-send"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2024 COVID-19 Test & Vaccination Booking System. All rights reserved. | Designed for Aptech eProject</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>