<?php
$host = 'localhost';
$dbname = 'hm_si';
$username = 'root';
$password = ''; 

try {
    
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
    $pdo->exec($sql);
    
    $pdo->exec("USE $dbname");
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    
    // Bikin akun, contoh: admin dan user
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    if ($stmt->fetchColumn() == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT); // Pakai bcrypt
        $insertSql = "INSERT INTO users (username, password) VALUES ('admin', :password)";
        $stmt = $pdo->prepare($insertSql);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->execute();
    }
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute(['user']);
    if ($stmt->fetchColumn() == 0) {
        $hashedPassword = password_hash('user123', PASSWORD_DEFAULT); // Pakai bcrypt
        $insertSql = "INSERT INTO users (username, password) VALUES ('user', :password)";
        $stmt = $pdo->prepare($insertSql);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->execute();
    }
    
    echo "Database and table setup sukses";
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>