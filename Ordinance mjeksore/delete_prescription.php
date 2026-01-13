<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$prescription_id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $prescription_id = $_POST['prescription_id'] ?? 0;
    
    if ($prescription_id) {
        try {
            $deleteStmt = $pdo->prepare("DELETE FROM prescriptions WHERE id = ?");
            $deleteStmt->execute([$prescription_id]);
            header('Location: prescriptions.php?deleted=1');
            exit;
        } catch(PDOException $e) {
            header('Location: prescriptions.php?error=deletefailed');
            exit;
        }
    }
}

try {
    $stmt = $pdo->prepare("SELECT pr.*, p.full_name, p.patient_id FROM prescriptions pr JOIN patients p ON pr.patient_id = p.id WHERE pr.id = ?");
    $stmt->execute([$prescription_id]);
    $prescription = $stmt->fetch();
    
    if (!$prescription) {
        header('Location: prescriptions.php');
        exit;
    }
} catch(PDOException $e) {
    header('Location: prescriptions.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Prescription - Medical Ordinance</title>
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
            <h1>Delete Prescription</h1>
            <a href="prescriptions.php" class="btn btn-secondary">← Back to Prescriptions</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="alert alert-error">
                    <strong>Warning!</strong> This action cannot be undone.
                </div>
                
                <div class="user-info-box">
                    <h3>Prescription Information</h3>
                    <table class="info-table">
                        <tr>
                            <td><strong>Patient:</strong></td>
                            <td><?php echo htmlspecialchars($prescription['full_name']); ?> (<?php echo htmlspecialchars($prescription['patient_id']); ?>)</td>
                        </tr>
                        <tr>
                            <td><strong>Medication:</strong></td>
                            <td><?php echo htmlspecialchars($prescription['medication_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Dosage:</strong></td>
                            <td><?php echo htmlspecialchars($prescription['dosage']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Frequency:</strong></td>
                            <td><?php echo htmlspecialchars($prescription['frequency']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Doctor:</strong></td>
                            <td><?php echo htmlspecialchars($prescription['doctor_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Date:</strong></td>
                            <td><?php echo date('M d, Y', strtotime($prescription['prescription_date'])); ?></td>
                        </tr>
                    </table>
                </div>
                
                <form method="POST" action="" class="delete-form">
                    <input type="hidden" name="prescription_id" value="<?php echo $prescription['id']; ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" required> 
                            I understand that this action cannot be undone and I want to delete this prescription.
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="background: var(--error-color);">Delete Prescription</button>
                        <a href="prescriptions.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

