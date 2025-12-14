<?php
session_start();
include 'db_setup.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi input
    if (empty($username) || empty($password) || empty($confirm_password)) {
        header('Location: register.php?error=Semua field harus diisi');
        exit();
    }

    if ($password !== $confirm_password) {
        header('Location: register.php?error=Password tidak cocok');
        exit();
    }

    if (strlen($password) < 6) {
        header('Location: register.php?error=Password minimal 6 karakter');
        exit();
    }

    // Cek apakah username sudah ada
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $existing_user = $stmt->fetch();

    if ($existing_user) {
        header('Location: register.php?error=Username sudah terdaftar');
        exit();
    }

    // Hash password dan simpan ke database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $result = $stmt->execute([$username, $hashed_password]);

        if ($result) {
            header('Location: register.php?success=Pendaftaran berhasil! Silakan login.');
            exit();
        } else {
            header('Location: register.php?error=Gagal mendaftar');
            exit();
        }
    } catch (PDOException $e) {
        header('Location: register.php?error=Terjadi kesalahan saat pendaftaran');
        exit();
    }
} else {
    header('Location: register.php');
    exit();
}