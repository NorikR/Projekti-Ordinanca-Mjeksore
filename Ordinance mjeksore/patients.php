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
        $stmt = $pdo->prepare("SELECT * FROM patients WHERE full_name LIKE ? OR patient_id LIKE ? OR phone LIKE ? ORDER BY created_at DESC");
        $stmt->execute(["%$search%", "%$search%", "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM patients ORDER BY created_at DESC");
    }
    $patients = $stmt->fetchAll();
} catch(PDOException $e) {
    $patients = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients - Medical Ordinance</title>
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
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>
            <div class="alert alert-success">Patient deleted successfully!</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php 
                if ($_GET['error'] === 'notfound') echo 'Patient not found.';
                elseif ($_GET['error'] === 'deletefailed') echo 'Failed to delete patient. Please try again.';
                ?>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <div>
                <h1>Patient Management</h1>
                <p>Manage all patient records</p>
            </div>
            <a href="add_patient.php" class="btn btn-primary">+ Add New Patient</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="search-form">
                    <input type="text" name="search" placeholder="Search by name, ID, or phone..." value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search): ?>
                        <a href="patients.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>All Patients (<?php echo count($patients); ?>)</h2>
            </div>
            <div class="card-body">
                <?php if (empty($patients)): ?>
                    <p class="text-center text-muted">No patients found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Patient ID</th>
                                    <th>Full Name</th>
                                    <th>Date of Birth</th>
                                    <th>Gender</th>
                                    <th>Phone</th>
                                    <th>Blood Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($patients as $patient): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($patient['patient_id']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($patient['date_of_birth'])); ?></td>
                                        <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                                        <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($patient['blood_type'] ?: 'N/A'); ?></td>
                                        <td>
                                            <a href="view_patient.php?id=<?php echo $patient['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                            <a href="delete_patient.php?id=<?php echo $patient['id']; ?>" class="btn btn-sm" style="background: var(--error-color); color: white;" onclick="return confirm('Are you sure you want to delete this patient? This will also delete all associated appointments, prescriptions, and medical records.');">Delete</a>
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

