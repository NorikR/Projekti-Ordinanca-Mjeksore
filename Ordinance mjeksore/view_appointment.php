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

$appointment_id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT a.*, p.full_name, p.patient_id, p.phone FROM appointments a JOIN patients p ON a.patient_id = p.id WHERE a.id = ?");
    $stmt->execute([$appointment_id]);
    $appointment = $stmt->fetch();
    
    if (!$appointment) {
        header('Location: appointments.php?error=notfound');
        exit;
    }
} catch(PDOException $e) {
    header('Location: appointments.php?error=loadfailed');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointment - Medical Ordinance</title>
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
            <h1>Appointment Details</h1>
            <div>
                <a href="appointments.php" class="btn btn-secondary">← Back to Appointments</a>
                <a href="delete_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;">Delete</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Appointment Information</h2>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Patient:</strong>
                        <span><?php echo htmlspecialchars($appointment['full_name']); ?> (<?php echo htmlspecialchars($appointment['patient_id']); ?>)</span>
                    </div>
                    <div class="info-item">
                        <strong>Date:</strong>
                        <span><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Time:</strong>
                        <span><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Doctor:</strong>
                        <span><?php echo htmlspecialchars($appointment['doctor_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Type:</strong>
                        <span><?php echo htmlspecialchars($appointment['appointment_type'] ?: 'N/A'); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Status:</strong>
                        <span class="badge badge-<?php echo strtolower($appointment['status']); ?>"><?php echo htmlspecialchars($appointment['status']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Patient Phone:</strong>
                        <span><?php echo htmlspecialchars($appointment['phone'] ?: 'N/A'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($appointment['reason']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Reason for Visit</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($appointment['reason'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($appointment['notes']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Notes</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($appointment['notes'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

