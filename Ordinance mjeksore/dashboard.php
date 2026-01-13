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

try {
    $patientCount = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
    $appointmentCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'Scheduled'")->fetchColumn();
    $todayAppointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE() AND status = 'Scheduled'")->fetchColumn();
    $recentRecords = $pdo->query("SELECT COUNT(*) FROM medical_records WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchColumn();
    
    $recentPatients = $pdo->query("SELECT * FROM patients ORDER BY created_at DESC LIMIT 5")->fetchAll();
    $upcomingAppointments = $pdo->query("SELECT a.*, p.full_name, p.phone FROM appointments a JOIN patients p ON a.patient_id = p.id WHERE a.appointment_date >= CURDATE() AND a.status = 'Scheduled' ORDER BY a.appointment_date, a.appointment_time LIMIT 5")->fetchAll();
} catch(PDOException $e) {
    $patientCount = 0;
    $appointmentCount = 0;
    $todayAppointments = 0;
    $recentRecords = 0;
    $recentPatients = [];
    $upcomingAppointments = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Dashboard - Medical Ordinance</title>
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
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="patients.php" class="nav-link">Patients</a>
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
            <h1>Medical Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?php echo $patientCount; ?></h3>
                    <p>Total Patients</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-content">
                    <h3><?php echo $appointmentCount; ?></h3>
                    <p>Scheduled Appointments</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-content">
                    <h3><?php echo $todayAppointments; ?></h3>
                    <p>Today's Appointments</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <h3><?php echo $recentRecords; ?></h3>
                    <p>Records This Week</p>
                </div>
            </div>
        </div>
        
        <div class="grid-2">
            <div class="card">
                <div class="card-header">
                    <h2>Recent Patients</h2>
                    <a href="patients.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentPatients)): ?>
                        <p class="text-muted">No patients registered yet.</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($recentPatients as $patient): ?>
                                <div class="list-item">
                                    <div>
                                        <strong><?php echo htmlspecialchars($patient['full_name']); ?></strong>
                                        <div class="text-muted small">ID: <?php echo htmlspecialchars($patient['patient_id']); ?></div>
                                    </div>
                                    <div class="text-muted small">
                                        <?php echo date('M d, Y', strtotime($patient['created_at'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2>Upcoming Appointments</h2>
                    <a href="appointments.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($upcomingAppointments)): ?>
                        <p class="text-muted">No upcoming appointments.</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($upcomingAppointments as $apt): ?>
                                <div class="list-item">
                                    <div>
                                        <strong><?php echo htmlspecialchars($apt['full_name']); ?></strong>
                                        <div class="text-muted small"><?php echo htmlspecialchars($apt['doctor_name']); ?></div>
                                    </div>
                                    <div class="text-muted small">
                                        <?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?><br>
                                        <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Quick Actions</h2>
            </div>
            <div class="card-body">
                <div class="action-grid">
                    <a href="add_patient.php" class="action-card">
                        <div class="action-icon">➕</div>
                        <h3>Add New Patient</h3>
                        <p>Register a new patient</p>
                    </a>
                    <a href="add_appointment.php" class="action-card">
                        <div class="action-icon">📅</div>
                        <h3>Schedule Appointment</h3>
                        <p>Book a new appointment</p>
                    </a>
                    <a href="add_prescription.php" class="action-card">
                        <div class="action-icon">💊</div>
                        <h3>New Prescription</h3>
                        <p>Create a prescription</p>
                    </a>
                    <a href="add_record.php" class="action-card">
                        <div class="action-icon">📋</div>
                        <h3>Medical Record</h3>
                        <p>Add medical record</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>
