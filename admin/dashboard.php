<?php
// admin/dashboard.php
require_once '../config.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header('Location: login.php');
    exit();
}

$page_title = 'Admin Dashboard';
include '../header.php';
include '../navbar.php';

$conn = getDB();

// Get counts
$patients_count = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
$hospitals_count = $conn->query("SELECT COUNT(*) as count FROM hospitals")->fetch_assoc()['count'];
$pending_hospitals = $conn->query("SELECT COUNT(*) as count FROM hospitals WHERE status = 'pending'")->fetch_assoc()['count'];
$appointments_today = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE booking_date = CURDATE()")->fetch_assoc()['count'];
$total_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];

// Get pending hospital approvals
$pending_hospitals_list = $conn->query("SELECT * FROM hospitals WHERE status = 'pending' ORDER BY created_at DESC LIMIT 5");
?>

<div class="page-header">
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Manage patients, hospitals, and reports</p>
    </div>
</div>

<div class="container">
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Total Patients</h6>
                        <h2><?php echo $patients_count; ?></h2>
                    </div>
                    <i class="bi bi-people" style="font-size: 48px; color: var(--primary-color);"></i>
                </div>
                <a href="manage-patients.php" class="stretched-link"></a>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Total Hospitals</h6>
                        <h2><?php echo $hospitals_count; ?></h2>
                    </div>
                    <i class="bi bi-hospital" style="font-size: 48px; color: #28a745;"></i>
                </div>
                <a href="manage-hospitals.php" class="stretched-link"></a>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Pending Approvals</h6>
                        <h2><?php echo $pending_hospitals; ?></h2>
                    </div>
                    <i class="bi bi-clock-history" style="font-size: 48px; color: #ffc107;"></i>
                </div>
                <a href="manage-hospitals.php?filter=pending" class="stretched-link"></a>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Today's Appointments</h6>
                        <h2><?php echo $appointments_today; ?></h2>
                    </div>
                    <i class="bi bi-calendar-day" style="font-size: 48px; color: #dc3545;"></i>
                </div>
                <a href="reports.php?date=today" class="stretched-link"></a>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <h4>Quick Actions</h4>
                <hr>
                <a href="manage-hospitals.php" class="btn btn-primary me-2">
                    <i class="bi bi-building"></i> Manage Hospitals
                </a>
                <a href="manage-patients.php" class="btn btn-success me-2">
                    <i class="bi bi-people"></i> Manage Patients
                </a>
                <a href="reports.php" class="btn btn-info me-2">
                    <i class="bi bi-graph-up"></i> View Reports
                </a>
                <a href="vaccine-inventory.php" class="btn btn-warning">
                    <i class="bi bi-shield"></i> Vaccine Inventory
                </a>
            </div>
        </div>
    </div>
    
    <!-- Pending Hospital Approvals -->
    <div class="row">
        <div class="col-12">
            <div class="table-container">
                <h4 class="mb-3">Pending Hospital Approvals</h4>
                <?php if($pending_hospitals_list->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Hospital Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>License No</th>
                                <th>Registered On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($hospital = $pending_hospitals_list->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $hospital['name']; ?></td>
                                <td><?php echo $hospital['email']; ?></td>
                                <td><?php echo $hospital['phone']; ?></td>
                                <td><?php echo $hospital['city']; ?></td>
                                <td><?php echo $hospital['license_no']; ?></td>
                                <td><?php echo date('d M Y', strtotime($hospital['created_at'])); ?></td>
                                <td>
                                    <a href="approve-hospital.php?id=<?php echo $hospital['id']; ?>" 
                                       class="btn btn-sm btn-success">
                                        Approve
                                    </a>
                                    <a href="reject-hospital.php?id=<?php echo $hospital['id']; ?>" 
                                       class="btn btn-sm btn-danger">
                                        Reject
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-center text-muted py-3">No pending hospital approvals</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>