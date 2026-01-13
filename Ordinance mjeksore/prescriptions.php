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
        $stmt = $pdo->prepare("SELECT pr.*, p.full_name, p.patient_id FROM prescriptions pr JOIN patients p ON pr.patient_id = p.id WHERE pr.status = ? ORDER BY pr.prescription_date DESC");
        $stmt->execute([$status]);
    } else {
        $stmt = $pdo->query("SELECT pr.*, p.full_name, p.patient_id FROM prescriptions pr JOIN patients p ON pr.patient_id = p.id ORDER BY pr.prescription_date DESC");
    }
    $prescriptions = $stmt->fetchAll();
} catch(PDOException $e) {
    $prescriptions = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescriptions - Medical Ordinance</title>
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
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>
            <div class="alert alert-success">Prescription deleted successfully!</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php 
                if ($_GET['error'] === 'deletefailed') echo 'Failed to delete prescription. Please try again.';
                ?>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <div>
                <h1>Prescription Management</h1>
                <p>Manage all prescriptions</p>
            </div>
            <a href="add_prescription.php" class="btn btn-primary">+ New Prescription</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="filter-tabs">
                    <a href="prescriptions.php" class="filter-tab <?php echo !$status ? 'active' : ''; ?>">All</a>
                    <a href="prescriptions.php?status=Active" class="filter-tab <?php echo $status === 'Active' ? 'active' : ''; ?>">Active</a>
                    <a href="prescriptions.php?status=Completed" class="filter-tab <?php echo $status === 'Completed' ? 'active' : ''; ?>">Completed</a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Prescriptions (<?php echo count($prescriptions); ?>)</h2>
            </div>
            <div class="card-body">
                <?php if (empty($prescriptions)): ?>
                    <p class="text-center text-muted">No prescriptions found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Medication</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Doctor</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prescriptions as $pres): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($pres['prescription_date'])); ?></td>
                                        <td><strong><?php echo htmlspecialchars($pres['full_name']); ?></strong><br><small><?php echo htmlspecialchars($pres['patient_id']); ?></small></td>
                                        <td><?php echo htmlspecialchars($pres['medication_name']); ?></td>
                                        <td><?php echo htmlspecialchars($pres['dosage']); ?></td>
                                        <td><?php echo htmlspecialchars($pres['frequency']); ?></td>
                                        <td><?php echo htmlspecialchars($pres['doctor_name']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($pres['status']); ?>">
                                                <?php echo htmlspecialchars($pres['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="view_prescription.php?id=<?php echo $pres['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                            <a href="delete_prescription.php?id=<?php echo $pres['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;" onclick="return confirm('Are you sure you want to delete this prescription?');">Delete</a>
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

