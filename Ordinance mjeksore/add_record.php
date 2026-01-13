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
    $visit_date = $_POST['visit_date'] ?? '';
    $doctor_name = trim($_POST['doctor_name'] ?? '');
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $symptoms = trim($_POST['symptoms'] ?? '');
    $treatment = trim($_POST['treatment'] ?? '');
    $vital_signs = trim($_POST['vital_signs'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    if (empty($patient_id) || empty($visit_date) || empty($doctor_name) || empty($diagnosis)) {
        $error = 'Please fill in all required fields';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO medical_records (patient_id, visit_date, doctor_name, diagnosis, symptoms, treatment, vital_signs, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$patient_id, $visit_date, $doctor_name, $diagnosis, $symptoms, $treatment, $vital_signs, $notes]);
            
            $success = 'Medical record added successfully!';
            $_POST = [];
        } catch(PDOException $e) {
            $error = 'Failed to add medical record. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medical Record - Medical Ordinance</title>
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
            <h1>Add Medical Record</h1>
            <a href="medical_records.php" class="btn btn-secondary">← Back to Records</a>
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
                            <label>Visit Date *</label>
                            <input type="date" name="visit_date" required value="<?php echo htmlspecialchars($_POST['visit_date'] ?? date('Y-m-d')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Doctor Name *</label>
                            <input type="text" name="doctor_name" required value="<?php echo htmlspecialchars($_POST['doctor_name'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <h3>Medical Information</h3>
                    <div class="form-group">
                        <label>Diagnosis *</label>
                        <textarea name="diagnosis" rows="3" required placeholder="Enter the diagnosis..."><?php echo htmlspecialchars($_POST['diagnosis'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Symptoms</label>
                        <textarea name="symptoms" rows="3" placeholder="Describe the symptoms..."><?php echo htmlspecialchars($_POST['symptoms'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Treatment</label>
                        <textarea name="treatment" rows="3" placeholder="Describe the treatment provided..."><?php echo htmlspecialchars($_POST['treatment'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Vital Signs</label>
                        <textarea name="vital_signs" rows="2" placeholder="e.g., BP: 120/80, Pulse: 72, Temperature: 98.6°F"><?php echo htmlspecialchars($_POST['vital_signs'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Additional Notes</label>
                        <textarea name="notes" rows="3" placeholder="Any additional notes or observations..."><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Medical Record</button>
                        <a href="medical_records.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

