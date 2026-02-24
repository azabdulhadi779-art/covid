<?php
// patient/dashboard.php
require_once '../config.php';

// Check if logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'patient') {
    header('Location: login.php');
    exit();
}

$page_title = 'Patient Dashboard';
include '../header.php';
include '../navbar.php';

$conn = getDB();
$patient_id = $_SESSION['user_id'];

// Get patient details
$patient = $conn->query("SELECT * FROM patients WHERE id = $patient_id")->fetch_assoc();

// Get appointment counts
$appointments = $conn->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
    FROM appointments 
    WHERE patient_id = $patient_id
")->fetch_assoc();

// Get recent appointments
$recent_appointments = $conn->query("
    SELECT a.*, h.name as hospital_name, h.address as hospital_address 
    FROM appointments a
    JOIN hospitals h ON a.hospital_id = h.id
    WHERE a.patient_id = $patient_id
    ORDER BY a.booking_date DESC
    LIMIT 5
");
?>

<div class="page-header">
    <div class="container">
        <h1>Welcome, <?php echo $patient['name']; ?>!</h1>
        <p class="lead">Manage your appointments and view results</p>
    </div>
</div>

<div class="container">
    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <i class="bi bi-calendar-check" style="font-size: 36px; color: var(--primary-color);"></i>
                <h3 class="mt-2"><?php echo $appointments['total'] ?? 0; ?></h3>
                <p class="text-muted">Total Appointments</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <i class="bi bi-hourglass-split" style="font-size: 36px; color: #ffc107;"></i>
                <h3 class="mt-2"><?php echo $appointments['pending'] ?? 0; ?></h3>
                <p class="text-muted">Pending</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <i class="bi bi-check-circle" style="font-size: 36px; color: #28a745;"></i>
                <h3 class="mt-2"><?php echo $appointments['approved'] ?? 0; ?></h3>
                <p class="text-muted">Approved</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <i class="bi bi-check2-all" style="font-size: 36px; color: #0d6efd;"></i>
                <h3 class="mt-2"><?php echo $appointments['completed'] ?? 0; ?></h3>
                <p class="text-muted">Completed</p>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <h4>Quick Actions</h4>
                <hr>
                <a href="book-appointment.php" class="btn btn-primary me-2">
                    <i class="bi bi-plus-circle"></i> Book New Appointment
                </a>
                <a href="my-appointments.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-calendar"></i> My Appointments
                </a>
                <a href="view-results.php" class="btn btn-outline-success me-2">
                    <i class="bi bi-file-text"></i> View Results
                </a>
                <a href="profile.php" class="btn btn-outline-secondary">
                    <i class="bi bi-gear"></i> Profile Settings
                </a>
            </div>
        </div>
    </div>
    
    <!-- Recent Appointments -->
    <div class="row">
        <div class="col-12">
            <div class="table-container">
                <h4 class="mb-3">Recent Appointments</h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($recent_appointments->num_rows > 0): ?>
                                <?php while($apt = $recent_appointments->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $apt['hospital_name']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($apt['booking_date'])); ?></td>
                                    <td><?php echo $apt['booking_time']; ?></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo ucfirst($apt['appointment_type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        switch($apt['status']) {
                                            case 'pending':
                                                $status_class = 'status-pending';
                                                break;
                                            case 'approved':
                                                $status_class = 'status-approved';
                                                break;
                                            case 'completed':
                                                $status_class = 'status-completed';
                                                break;
                                            case 'rejected':
                                                $status_class = 'status-rejected';
                                                break;
                                        }
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo ucfirst($apt['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="appointment-details.php?id=<?php echo $apt['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-calendar-x" style="font-size: 48px; color: #ccc;"></i>
                                        <p class="mt-2">No appointments found</p>
                                        <a href="book-appointment.php" class="btn btn-primary">
                                            Book your first appointment
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>