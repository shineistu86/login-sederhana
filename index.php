<?php
// cek login
include 'cek_login.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>Selamat datang di dashboard Himpunan Mahasiswa Sistem Informasi.</p>
    <a href="logout.php">Logout</a>
</body>
</html>