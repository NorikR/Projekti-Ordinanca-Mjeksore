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

$patient_id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->execute([$patient_id]);
    $patient = $stmt->fetch();
    
    if (!$patient) {
        header('Location: patients.php?error=notfound');
        exit;
    }
    
    $appointments = $pdo->prepare("SELECT * FROM appointments WHERE patient_id = ? ORDER BY appointment_date DESC, appointment_time DESC LIMIT 5");
    $appointments->execute([$patient_id]);
    $recentAppointments = $appointments->fetchAll();
    
    $prescriptions = $pdo->prepare("SELECT * FROM prescriptions WHERE patient_id = ? ORDER BY prescription_date DESC LIMIT 5");
    $prescriptions->execute([$patient_id]);
    $recentPrescriptions = $prescriptions->fetchAll();
    
    $records = $pdo->prepare("SELECT * FROM medical_records WHERE patient_id = ? ORDER BY visit_date DESC LIMIT 5");
    $records->execute([$patient_id]);
    $recentRecords = $records->fetchAll();
} catch(PDOException $e) {
    header('Location: patients.php?error=loadfailed');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient - Medical Ordinance</title>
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
            <h1>Patient Details</h1>
            <div>
                <a href="patients.php" class="btn btn-secondary">← Back to Patients</a>
                <a href="delete_patient.php?id=<?php echo $patient['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;">Delete</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Personal Information</h2>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Patient ID:</strong>
                        <span><?php echo htmlspecialchars($patient['patient_id']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Full Name:</strong>
                        <span><?php echo htmlspecialchars($patient['full_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Date of Birth:</strong>
                        <span><?php echo date('M d, Y', strtotime($patient['date_of_birth'])); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Gender:</strong>
                        <span><?php echo htmlspecialchars($patient['gender']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Phone:</strong>
                        <span><?php echo htmlspecialchars($patient['phone'] ?: 'N/A'); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Email:</strong>
                        <span><?php echo htmlspecialchars($patient['email'] ?: 'N/A'); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Address:</strong>
                        <span><?php echo htmlspecialchars($patient['address'] ?: 'N/A'); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Blood Type:</strong>
                        <span><?php echo htmlspecialchars($patient['blood_type'] ?: 'N/A'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Emergency Contact</h2>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Contact Name:</strong>
                        <span><?php echo htmlspecialchars($patient['emergency_contact'] ?: 'N/A'); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Contact Phone:</strong>
                        <span><?php echo htmlspecialchars($patient['emergency_phone'] ?: 'N/A'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($patient['allergies']): ?>
        <div class="card">
            <div class="card-header">
                <h2>Allergies</h2>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($patient['allergies'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="grid-2">
            <div class="card">
                <div class="card-header">
                    <h2>Recent Appointments</h2>
                    <a href="appointments.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentAppointments)): ?>
                        <p class="text-muted">No appointments found.</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($recentAppointments as $apt): ?>
                                <div class="list-item">
                                    <div>
                                        <strong><?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?></strong>
                                        <div class="text-muted small"><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?> - <?php echo htmlspecialchars($apt['doctor_name']); ?></div>
                                    </div>
                                    <span class="badge badge-<?php echo strtolower($apt['status']); ?>"><?php echo htmlspecialchars($apt['status']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2>Recent Prescriptions</h2>
                    <a href="prescriptions.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentPrescriptions)): ?>
                        <p class="text-muted">No prescriptions found.</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($recentPrescriptions as $pres): ?>
                                <div class="list-item">
                                    <div>
                                        <strong><?php echo htmlspecialchars($pres['medication_name']); ?></strong>
                                        <div class="text-muted small"><?php echo htmlspecialchars($pres['dosage']); ?> - <?php echo htmlspecialchars($pres['frequency']); ?></div>
                                    </div>
                                    <span class="badge badge-<?php echo strtolower($pres['status']); ?>"><?php echo htmlspecialchars($pres['status']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Recent Medical Records</h2>
                <a href="medical_records.php" class="btn btn-primary btn-sm">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($recentRecords)): ?>
                    <p class="text-muted">No medical records found.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($recentRecords as $record): ?>
                            <div class="list-item">
                                <div>
                                    <strong><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></strong>
                                    <div class="text-muted small"><?php echo htmlspecialchars($record['doctor_name']); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars(substr($record['diagnosis'], 0, 100)); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

