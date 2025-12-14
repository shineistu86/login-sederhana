<?php
session_start();

// Check login status
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    // Belum login, redirect ke page login
    header('Location: login.php');
    exit();
}
?>