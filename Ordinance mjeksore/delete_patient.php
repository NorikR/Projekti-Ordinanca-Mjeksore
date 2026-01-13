<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$patient_id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $patient_id = $_POST['patient_id'] ?? 0;
    
    if ($patient_id) {
        try {
            $checkStmt = $pdo->prepare("SELECT id, full_name, patient_id FROM patients WHERE id = ?");
            $checkStmt->execute([$patient_id]);
            $patient = $checkStmt->fetch();
            
            if ($patient) {
                $deleteStmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
                $deleteStmt->execute([$patient_id]);
                header('Location: patients.php?deleted=1');
                exit;
            } else {
                header('Location: patients.php?error=notfound');
                exit;
            }
        } catch(PDOException $e) {
            header('Location: patients.php?error=deletefailed');
            exit;
        }
    }
}

try {
    $stmt = $pdo->prepare("SELECT id, full_name, patient_id FROM patients WHERE id = ?");
    $stmt->execute([$patient_id]);
    $patient = $stmt->fetch();
    
    if (!$patient) {
        header('Location: patients.php');
        exit;
    }
} catch(PDOException $e) {
    header('Location: patients.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Patient - Medical Ordinance</title>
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
                <a href="patients.php" class="nav-link active">Patients</a>
                <a href="appointments.php" class="nav-link">Appointments</a>
                <a href="prescriptions.php" class="nav-link">Prescriptions</a>
                <a href="medical_records.php" class="nav-link">Medical Records</a>
                <span class="nav-user"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Delete Patient</h1>
            <a href="patients.php" class="btn btn-secondary">← Back to Patients</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="alert alert-error">
                    <strong>Warning!</strong> Deleting this patient will also delete all associated appointments, prescriptions, and medical records. This action cannot be undone.
                </div>
                
                <div class="user-info-box">
                    <h3>Patient Information</h3>
                    <table class="info-table">
                        <tr>
                            <td><strong>Patient ID:</strong></td>
                            <td><?php echo htmlspecialchars($patient['patient_id']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Full Name:</strong></td>
                            <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                        </tr>
                    </table>
                </div>
                
                <form method="POST" action="" class="delete-form">
                    <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" required> 
                            I understand that this action cannot be undone and I want to delete this patient and all associated records.
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="background: var(--error-color);">Delete Patient</button>
                        <a href="patients.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

