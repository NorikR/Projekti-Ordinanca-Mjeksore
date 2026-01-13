<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$user_id = $_GET['id'] ?? 0;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $user_id = $_POST['user_id'] ?? 0;
    
    if ($user_id && $user_id != $_SESSION['user_id']) {
        try {
            $checkStmt = $pdo->prepare("SELECT id, username, user_type FROM users WHERE id = ?");
            $checkStmt->execute([$user_id]);
            $user = $checkStmt->fetch();
            
            if ($user) {
                $deleteStmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $deleteStmt->execute([$user_id]);
                $success = 'User account deleted successfully!';
                header('Location: admin.php?deleted=1');
                exit;
            } else {
                $error = 'User not found';
            }
        } catch(PDOException $e) {
            $error = 'Failed to delete user. Please try again.';
        }
    } else {
        $error = 'Cannot delete your own account or invalid user ID';
    }
}

try {
    $stmt = $pdo->prepare("SELECT id, username, full_name, email, user_type FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header('Location: admin.php');
        exit;
    }
} catch(PDOException $e) {
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User - Medical Ordinance</title>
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
                <a href="admin.php" class="nav-link">Admin Dashboard</a>
                <span class="nav-user">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Delete User Account</h1>
            <a href="admin.php" class="btn btn-secondary">← Back to Admin</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <div class="alert alert-error">
                    <strong>Warning!</strong> You are about to delete a user account. This action cannot be undone.
                </div>
                
                <div class="user-info-box">
                    <h3>User Information</h3>
                    <table class="info-table">
                        <tr>
                            <td><strong>Full Name:</strong></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Username:</strong></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Account Type:</strong></td>
                            <td>
                                <span class="badge <?php echo $user['user_type'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                    <?php echo ucfirst($user['user_type']); ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <form method="POST" action="" class="delete-form">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" required> 
                            I understand that this action cannot be undone and I want to delete this account.
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="background: var(--error-color);">Delete Account</button>
                        <a href="admin.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>

