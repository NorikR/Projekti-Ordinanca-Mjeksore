<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$appointment_id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $appointment_id = $_POST['appointment_id'] ?? 0;
    
    if ($appointment_id) {
        try {
            $deleteStmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $deleteStmt->execute([$appointment_id]);
            header('Location: appointments.php?deleted=1');
            exit;
        } catch(PDOException $e) {
            header('Location: appointments.php?error=deletefailed');
            exit;
        }
    }
}

try {
    $stmt = $pdo->prepare("SELECT a.*, p.full_name, p.patient_id FROM appointments a JOIN patients p ON a.patient_id = p.id WHERE a.id = ?");
    $stmt->execute([$appointment_id]);
    $appointment = $stmt->fetch();
    
    if (!$appointment) {
        header('Location: appointments.php');
        exit;
    }
} catch(PDOException $e) {
    header('Location: appointments.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Appointment - Medical Ordinance</title>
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
            <h1>Delete Appointment</h1>
            <a href="appointments.php" class="btn btn-secondary">← Back to Appointments</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="alert alert-error">
                    <strong>Warning!</strong> This action cannot be undone.
                </div>
                
                <div class="user-info-box">
                    <h3>Appointment Information</h3>
                    <table class="info-table">
                        <tr>
                            <td><strong>Patient:</strong></td>
                            <td><?php echo htmlspecialchars($appointment['full_name']); ?> (<?php echo htmlspecialchars($appointment['patient_id']); ?>)</td>
                        </tr>
                        <tr>
                            <td><strong>Date:</strong></td>
                            <td><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Time:</strong></td>
                            <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Doctor:</strong></td>
                            <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Type:</strong></td>
                            <td><?php echo htmlspecialchars($appointment['appointment_type']); ?></td>
                        </tr>
                    </table>
                </div>
                
                <form method="POST" action="" class="delete-form">
                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" required> 
                            I understand that this action cannot be undone and I want to delete this appointment.
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="background: var(--error-color);">Delete Appointment</button>
                        <a href="appointments.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

