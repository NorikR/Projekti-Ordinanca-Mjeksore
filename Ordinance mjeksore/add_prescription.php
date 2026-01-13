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
    $prescription_date = $_POST['prescription_date'] ?? '';
    $medication_name = trim($_POST['medication_name'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $frequency = trim($_POST['frequency'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    
    if (empty($patient_id) || empty($doctor_name) || empty($prescription_date) || empty($medication_name) || empty($dosage) || empty($frequency)) {
        $error = 'Please fill in all required fields';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO prescriptions (patient_id, doctor_name, prescription_date, medication_name, dosage, frequency, duration, instructions, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Active')
            ");
            $stmt->execute([$patient_id, $doctor_name, $prescription_date, $medication_name, $dosage, $frequency, $duration, $instructions]);
            
            $success = 'Prescription created successfully!';
            $_POST = [];
        } catch(PDOException $e) {
            $error = 'Failed to create prescription. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Prescription - Medical Ordinance</title>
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
            <h1>Create Prescription</h1>
            <a href="prescriptions.php" class="btn btn-secondary">← Back to Prescriptions</a>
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
                        <div class="form-group">
                            <label>Prescription Date *</label>
                            <input type="date" name="prescription_date" required value="<?php echo htmlspecialchars($_POST['prescription_date'] ?? date('Y-m-d')); ?>">
                        </div>
                    </div>
                    
                    <h3>Medication Details</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Medication Name *</label>
                            <input type="text" name="medication_name" required value="<?php echo htmlspecialchars($_POST['medication_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Dosage *</label>
                            <input type="text" name="dosage" required placeholder="e.g., 500mg" value="<?php echo htmlspecialchars($_POST['dosage'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Frequency *</label>
                            <input type="text" name="frequency" required placeholder="e.g., Twice daily" value="<?php echo htmlspecialchars($_POST['frequency'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Duration</label>
                            <input type="text" name="duration" placeholder="e.g., 7 days" value="<?php echo htmlspecialchars($_POST['duration'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Instructions</label>
                        <textarea name="instructions" rows="3" placeholder="Special instructions for taking the medication..."><?php echo htmlspecialchars($_POST['instructions'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Create Prescription</button>
                        <a href="prescriptions.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

