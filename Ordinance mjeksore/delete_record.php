<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$record_id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $record_id = $_POST['record_id'] ?? 0;
    
    if ($record_id) {
        try {
            $deleteStmt = $pdo->prepare("DELETE FROM medical_records WHERE id = ?");
            $deleteStmt->execute([$record_id]);
            header('Location: medical_records.php?deleted=1');
            exit;
        } catch(PDOException $e) {
            header('Location: medical_records.php?error=deletefailed');
            exit;
        }
    }
}

try {
    $stmt = $pdo->prepare("SELECT mr.*, p.full_name, p.patient_id FROM medical_records mr JOIN patients p ON mr.patient_id = p.id WHERE mr.id = ?");
    $stmt->execute([$record_id]);
    $record = $stmt->fetch();
    
    if (!$record) {
        header('Location: medical_records.php');
        exit;
    }
} catch(PDOException $e) {
    header('Location: medical_records.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Medical Record - Medical Ordinance</title>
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
            <h1>Delete Medical Record</h1>
            <a href="medical_records.php" class="btn btn-secondary">← Back to Medical Records</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="alert alert-error">
                    <strong>Warning!</strong> This action cannot be undone.
                </div>
                
                <div class="user-info-box">
                    <h3>Medical Record Information</h3>
                    <table class="info-table">
                        <tr>
                            <td><strong>Patient:</strong></td>
                            <td><?php echo htmlspecialchars($record['full_name']); ?> (<?php echo htmlspecialchars($record['patient_id']); ?>)</td>
                        </tr>
                        <tr>
                            <td><strong>Visit Date:</strong></td>
                            <td><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Doctor:</strong></td>
                            <td><?php echo htmlspecialchars($record['doctor_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Diagnosis:</strong></td>
                            <td><?php echo htmlspecialchars($record['diagnosis']); ?></td>
                        </tr>
                    </table>
                </div>
                
                <form method="POST" action="" class="delete-form">
                    <input type="hidden" name="record_id" value="<?php echo $record['id']; ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" required> 
                            I understand that this action cannot be undone and I want to delete this medical record.
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="background: var(--error-color);">Delete Medical Record</button>
                        <a href="medical_records.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

