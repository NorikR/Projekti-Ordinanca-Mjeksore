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

$status = $_GET['status'] ?? '';

try {
    if ($status) {
        $stmt = $pdo->prepare("SELECT a.*, p.full_name, p.phone FROM appointments a JOIN patients p ON a.patient_id = p.id WHERE a.status = ? ORDER BY a.appointment_date, a.appointment_time");
        $stmt->execute([$status]);
    } else {
        $stmt = $pdo->query("SELECT a.*, p.full_name, p.phone FROM appointments a JOIN patients p ON a.patient_id = p.id ORDER BY a.appointment_date, a.appointment_time");
    }
    $appointments = $stmt->fetchAll();
} catch(PDOException $e) {
    $appointments = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Medical Ordinance</title>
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
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>
            <div class="alert alert-success">Appointment deleted successfully!</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php 
                if ($_GET['error'] === 'deletefailed') echo 'Failed to delete appointment. Please try again.';
                ?>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <div>
                <h1>Appointment Management</h1>
                <p>Schedule and manage appointments</p>
            </div>
            <a href="add_appointment.php" class="btn btn-primary">+ Schedule Appointment</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="filter-tabs">
                    <a href="appointments.php" class="filter-tab <?php echo !$status ? 'active' : ''; ?>">All</a>
                    <a href="appointments.php?status=Scheduled" class="filter-tab <?php echo $status === 'Scheduled' ? 'active' : ''; ?>">Scheduled</a>
                    <a href="appointments.php?status=Completed" class="filter-tab <?php echo $status === 'Completed' ? 'active' : ''; ?>">Completed</a>
                    <a href="appointments.php?status=Cancelled" class="filter-tab <?php echo $status === 'Cancelled' ? 'active' : ''; ?>">Cancelled</a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Appointments (<?php echo count($appointments); ?>)</h2>
            </div>
            <div class="card-body">
                <?php if (empty($appointments)): ?>
                    <p class="text-center text-muted">No appointments found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $apt): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                        <td><strong><?php echo htmlspecialchars($apt['full_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                        <td><?php echo htmlspecialchars($apt['appointment_type']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($apt['status']); ?>">
                                                <?php echo htmlspecialchars($apt['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="view_appointment.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                            <a href="delete_appointment.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;" onclick="return confirm('Are you sure you want to delete this appointment?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

