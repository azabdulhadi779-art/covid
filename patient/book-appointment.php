<?php
// patient/book-appointment.php
require_once '../config.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'patient') {
    header('Location: login.php');
    exit();
}

$page_title = 'Book Appointment';
include '../header.php';
include '../navbar.php';

$conn = getDB();
$patient_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get all approved hospitals
$hospitals = $conn->query("SELECT * FROM hospitals WHERE status = 'approved' ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hospital_id = mysqli_real_escape_string($conn, $_POST['hospital_id']);
    $appointment_type = mysqli_real_escape_string($conn, $_POST['appointment_type']);
    $booking_date = mysqli_real_escape_string($conn, $_POST['booking_date']);
    $booking_time = mysqli_real_escape_string($conn, $_POST['booking_time']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    // Check if slot is available
    $check = $conn->query("
        SELECT * FROM appointments 
        WHERE hospital_id = $hospital_id 
        AND booking_date = '$booking_date' 
        AND booking_time = '$booking_time'
        AND status != 'rejected'
    ");
    
    if ($check->num_rows > 0) {
        $error = 'This time slot is already booked. Please choose another time.';
    } else {
        $sql = "INSERT INTO appointments (patient_id, hospital_id, appointment_type, booking_date, booking_time, notes, status) 
                VALUES ($patient_id, $hospital_id, '$appointment_type', '$booking_date', '$booking_time', '$notes', 'pending')";
        
        if ($conn->query($sql)) {
            $success = 'Appointment booked successfully! Waiting for hospital approval.';
        } else {
            $error = 'Booking failed: ' . $conn->error;
        }
    }
}
?>

<div class="page-header">
    <div class="container">
        <h1>Book Appointment</h1>
        <p>Schedule your COVID test or vaccination</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="form-container">
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="bookingForm">
                    <div class="mb-3">
                        <label class="form-label">Select Hospital</label>
                        <select name="hospital_id" class="form-select form-select-lg" required>
                            <option value="">Choose hospital...</option>
                            <?php while($hospital = $hospitals->fetch_assoc()): ?>
                            <option value="<?php echo $hospital['id']; ?>">
                                <?php echo $hospital['name']; ?> - <?php echo $hospital['city']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Appointment Type</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="appointment_type" value="test" required>
                                <label class="form-check-label">COVID Test</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="appointment_type" value="vaccination">
                                <label class="form-check-label">Vaccination</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="appointment_type" value="both">
                                <label class="form-check-label">Both</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Preferred Date</label>
                            <input type="date" name="booking_date" class="form-control" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Preferred Time</label>
                            <select name="booking_time" class="form-select" required>
                                <option value="">Select time</option>
                                <option value="09:00 AM">09:00 AM</option>
                                <option value="10:00 AM">10:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="12:00 PM">12:00 PM</option>
                                <option value="02:00 PM">02:00 PM</option>
                                <option value="03:00 PM">03:00 PM</option>
                                <option value="04:00 PM">04:00 PM</option>
                                <option value="05:00 PM">05:00 PM</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Additional Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="3" 
                                  placeholder="Any specific requirements or symptoms..."></textarea>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" required>
                            <label class="form-check-label">
                                I confirm that the information provided is correct
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-calendar-check"></i> Book Appointment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    var date = new Date(document.querySelector('input[name="booking_date"]').value);
    var day = date.getDay();
    
    if (day === 0) {
        e.preventDefault();
        alert('Appointments are not available on Sundays. Please select another date.');
    }
});
</script>

<?php include '../footer.php'; ?>