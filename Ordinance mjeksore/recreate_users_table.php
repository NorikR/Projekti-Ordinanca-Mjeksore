<?php
/**
 * Script to recreate users table and admin account
 * 
 * Note: If you encounter a tablespace error, you may need to:
 * 1. Restart MySQL in XAMPP, OR
 * 2. Use phpMyAdmin to drop the users table manually, OR
 * 3. Run this script via browser instead of command line
 */

require_once 'config.php';

try {
    // Try to clear existing data first (if table exists)
    try {
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        $pdo->exec("DELETE FROM login_history");
        $pdo->exec("DELETE FROM users");
        $pdo->exec("ALTER TABLE users AUTO_INCREMENT = 1");
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        echo "✅ Cleared existing users and login_history data<br>";
    } catch(PDOException $e) {
        // Table might not exist, continue to create it
        echo "ℹ️ No existing data to clear (this is OK if tables don't exist)<br>";
    }
    
    // Check if users table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
    
    if (!$tableCheck) {
        // Create users table
        $pdo->exec("
            CREATE TABLE users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                user_type ENUM('user', 'admin') DEFAULT 'user',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                last_login TIMESTAMP NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        echo "✅ Created users table<br>";
    }
    
    // Check if login_history table exists
    $loginHistoryCheck = $pdo->query("SHOW TABLES LIKE 'login_history'")->fetch();
    if (!$loginHistoryCheck) {
        $pdo->exec("
            CREATE TABLE login_history (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                ip_address VARCHAR(45),
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        echo "✅ Created login_history table<br>";
    }
    
    // Create admin account
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $adminEmail = 'admin@medicalordinance.com';
    $adminName = 'Administrator';
    
    // Check if admin exists, delete if it does
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
    $checkStmt->execute();
    if ($checkStmt->fetch()) {
        $deleteStmt = $pdo->prepare("DELETE FROM users WHERE username = 'admin'");
        $deleteStmt->execute();
    }
    
    $insertStmt = $pdo->prepare("
        INSERT INTO users (username, email, password, full_name, user_type) 
        VALUES (?, ?, ?, ?, 'admin')
    ");
    $insertStmt->execute(['admin', $adminEmail, $adminPassword, $adminName]);
    echo "✅ Admin account created successfully!<br>";
    
    echo "<br><strong>Admin Credentials:</strong><br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong><br>";
    
    echo "<br>✅ Users table is ready and admin account created!<br>";
    echo "<a href='index.php'>Go to Login Page</a>";
    
} catch(PDOException $e) {
    if (strpos($e->getMessage(), 'Tablespace') !== false) {
        echo "❌ MySQL Tablespace Error detected.<br>";
        echo "Please do ONE of the following:<br>";
        echo "1. Restart MySQL in XAMPP Control Panel, then refresh this page<br>";
        echo "2. Access this script via browser (http://localhost/...) instead of command line<br>";
        echo "3. Use phpMyAdmin to manually drop the users table, then refresh this page<br>";
        echo "<br>Error details: " . htmlspecialchars($e->getMessage());
    } else {
        die("❌ Error: " . htmlspecialchars($e->getMessage()));
    }
}
?>
