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

$record_id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT mr.*, p.full_name, p.patient_id FROM medical_records mr JOIN patients p ON mr.patient_id = p.id WHERE mr.id = ?");
    $stmt->execute([$record_id]);
    $record = $stmt->fetch();
    
    if (!$record) {
        header('Location: medical_records.php?error=notfound');
        exit;
    }
} catch(PDOException $e) {
    header('Location: medical_records.php?error=loadfailed');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Record - Medical Ordinance</title>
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
                <a href="appointments.php" class="nav-link">Appointments</a>
                <a href="prescriptions.php" class="nav-link">Prescriptions</a>
                <a href="medical_records.php" class="nav-link active">Medical Records</a>
                <span class="nav-user"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Medical Record Details</h1>
            <div>
                <a href="medical_records.php" class="btn btn-secondary">← Back to Medical Records</a>
                <a href="delete_record.php?id=<?php echo $record['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;">Delete</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Patient Information</h2>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Patient:</strong>
                        <span><?php echo htmlspecialchars($record['full_name']); ?> (<?php echo htmlspecialchars($record['patient_id']); ?>)</span>
                    </div>
                    <div class="info-item">
                        <strong>Visit Date:</strong>
                        <span><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Doctor:</strong>
                        <span><?php echo htmlspecialchars($record['doctor_name']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Diagnosis</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($record['diagnosis'])); ?></p>
            </div>
        </div>
        
        <?php if ($record['symptoms']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Symptoms</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($record['symptoms'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($record['treatment']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Treatment</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($record['treatment'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($record['vital_signs']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Vital Signs</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($record['vital_signs'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($record['notes']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Additional Notes</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($record['notes'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

