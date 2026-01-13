<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SESSION['user_type'] === 'admin') {
    header('Location: admin.php');
    exit;
}

$error = '';
$success = '';

try {
    $patients = $pdo->query("SELECT id, patient_id, full_name FROM patients ORDER BY full_name")->fetchAll();
} catch(PDOException $e) {
    $patients = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? '';
    $doctor_name = trim($_POST['doctor_name'] ?? '');
    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';
    $appointment_type = trim($_POST['appointment_type'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    
    if (empty($patient_id) || empty($doctor_name) || empty($appointment_date) || empty($appointment_time)) {
        $error = 'Please fill in all required fields';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO appointments (patient_id, doctor_name, appointment_date, appointment_time, appointment_type, reason, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'Scheduled')
            ");
            $stmt->execute([$patient_id, $doctor_name, $appointment_date, $appointment_time, $appointment_type, $reason]);
            
            $success = 'Appointment scheduled successfully!';
            $_POST = [];
        } catch(PDOException $e) {
            $error = 'Failed to schedule appointment. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Appointment - Medical Ordinance</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <span class="medical-icon">⚕</span>
                <span>Medical Ordinance</span>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="patients.php" class="nav-link">Patients</a>
                <a href="appointments.php" class="nav-link active">Appointments</a>
                <a href="prescriptions.php" class="nav-link">Prescriptions</a>
                <a href="medical_records.php" class="nav-link">Medical Records</a>
                <span class="nav-user"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Schedule Appointment</h1>
            <a href="appointments.php" class="btn btn-secondary">← Back to Appointments</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="" class="medical-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Patient *</label>
                            <select name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php foreach ($patients as $patient): ?>
                                    <option value="<?php echo $patient['id']; ?>" <?php echo ($_POST['patient_id'] ?? '') == $patient['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($patient['patient_id'] . ' - ' . $patient['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Doctor Name *</label>
                            <input type="text" name="doctor_name" required value="<?php echo htmlspecialchars($_POST['doctor_name'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Appointment Date *</label>
                            <input type="date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($_POST['appointment_date'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Appointment Time *</label>
                            <input type="time" name="appointment_time" required value="<?php echo htmlspecialchars($_POST['appointment_time'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Appointment Type</label>
                            <select name="appointment_type">
                                <option value="">Select Type</option>
                                <option value="Consultation" <?php echo ($_POST['appointment_type'] ?? '') === 'Consultation' ? 'selected' : ''; ?>>Consultation</option>
                                <option value="Follow-up" <?php echo ($_POST['appointment_type'] ?? '') === 'Follow-up' ? 'selected' : ''; ?>>Follow-up</option>
                                <option value="Check-up" <?php echo ($_POST['appointment_type'] ?? '') === 'Check-up' ? 'selected' : ''; ?>>Check-up</option>
                                <option value="Emergency" <?php echo ($_POST['appointment_type'] ?? '') === 'Emergency' ? 'selected' : ''; ?>>Emergency</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Reason for Visit</label>
                        <textarea name="reason" rows="3" placeholder="Describe the reason for this appointment..."><?php echo htmlspecialchars($_POST['reason'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Schedule Appointment</button>
                        <a href="appointments.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

