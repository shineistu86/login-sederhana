<?php
session_start();

$host = 'localhost';
$dbname = 'hm_si';
$db_username = 'root'; 
$db_password = ''; 

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $db_username, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Mengecek apakah form dikirim
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        // Prepare statement untuk mencegah SQL Injection
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        // Mengambil data user
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify user ada dan password benar
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['status'] = 'login';
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            
            // Redirect KE index.php
            header('Location: index.php');
            exit();
        } else {
            // kembali ke halaman login dengan pesan error
            header('Location: login.php?error=Username atau password salah');
            exit();
        }
    } else {
        // Jika diakses langsung tanpa metode POST, redirect ke login
        header('Location: login.php');
        exit();
    }
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>