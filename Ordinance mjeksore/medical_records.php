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

$search = $_GET['search'] ?? '';

try {
    if ($search) {
        $stmt = $pdo->prepare("SELECT mr.*, p.full_name, p.patient_id FROM medical_records mr JOIN patients p ON mr.patient_id = p.id WHERE p.full_name LIKE ? OR p.patient_id LIKE ? ORDER BY mr.visit_date DESC");
        $stmt->execute(["%$search%", "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT mr.*, p.full_name, p.patient_id FROM medical_records mr JOIN patients p ON mr.patient_id = p.id ORDER BY mr.visit_date DESC");
    }
    $records = $stmt->fetchAll();
} catch(PDOException $e) {
    $records = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - Medical Ordinance</title>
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
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>
            <div class="alert alert-success">Medical record deleted successfully!</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php 
                if ($_GET['error'] === 'deletefailed') echo 'Failed to delete medical record. Please try again.';
                ?>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <div>
                <h1>Medical Records</h1>
                <p>View and manage patient medical history</p>
            </div>
            <a href="add_record.php" class="btn btn-primary">+ Add Medical Record</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="search-form">
                    <input type="text" name="search" placeholder="Search by patient name or ID..." value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search): ?>
                        <a href="medical_records.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Medical Records (<?php echo count($records); ?>)</h2>
            </div>
            <div class="card-body">
                <?php if (empty($records)): ?>
                    <p class="text-center text-muted">No medical records found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Visit Date</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Diagnosis</th>
                                    <th>Treatment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($records as $record): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></td>
                                        <td><strong><?php echo htmlspecialchars($record['full_name']); ?></strong><br><small><?php echo htmlspecialchars($record['patient_id']); ?></small></td>
                                        <td><?php echo htmlspecialchars($record['doctor_name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($record['diagnosis'], 0, 50)) . (strlen($record['diagnosis']) > 50 ? '...' : ''); ?></td>
                                        <td><?php echo htmlspecialchars(substr($record['treatment'], 0, 50)) . (strlen($record['treatment']) > 50 ? '...' : ''); ?></td>
                                        <td>
                                            <a href="view_record.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                            <a href="delete_record.php?id=<?php echo $record['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;" onclick="return confirm('Are you sure you want to delete this medical record?');">Delete</a>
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

