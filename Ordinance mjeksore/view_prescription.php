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

$prescription_id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT pr.*, p.full_name, p.patient_id FROM prescriptions pr JOIN patients p ON pr.patient_id = p.id WHERE pr.id = ?");
    $stmt->execute([$prescription_id]);
    $prescription = $stmt->fetch();
    
    if (!$prescription) {
        header('Location: prescriptions.php?error=notfound');
        exit;
    }
} catch(PDOException $e) {
    header('Location: prescriptions.php?error=loadfailed');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Prescription - Medical Ordinance</title>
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
                <a href="prescriptions.php" class="nav-link active">Prescriptions</a>
                <a href="medical_records.php" class="nav-link">Medical Records</a>
                <span class="nav-user"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Prescription Details</h1>
            <div>
                <a href="prescriptions.php" class="btn btn-secondary">← Back to Prescriptions</a>
                <a href="delete_prescription.php?id=<?php echo $prescription['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;">Delete</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Prescription Information</h2>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Patient:</strong>
                        <span><?php echo htmlspecialchars($prescription['full_name']); ?> (<?php echo htmlspecialchars($prescription['patient_id']); ?>)</span>
                    </div>
                    <div class="info-item">
                        <strong>Prescription Date:</strong>
                        <span><?php echo date('M d, Y', strtotime($prescription['prescription_date'])); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Doctor:</strong>
                        <span><?php echo htmlspecialchars($prescription['doctor_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Status:</strong>
                        <span class="badge badge-<?php echo strtolower($prescription['status']); ?>"><?php echo htmlspecialchars($prescription['status']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Medication Details</h2>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Medication Name:</strong>
                        <span><?php echo htmlspecialchars($prescription['medication_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Dosage:</strong>
                        <span><?php echo htmlspecialchars($prescription['dosage']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Frequency:</strong>
                        <span><?php echo htmlspecialchars($prescription['frequency']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Duration:</strong>
                        <span><?php echo htmlspecialchars($prescription['duration'] ?: 'N/A'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($prescription['instructions']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Instructions</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($prescription['instructions'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

