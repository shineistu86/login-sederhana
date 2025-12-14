<?php
session_start();

$_SESSION = array();

// Cek apakah session menggunakan cookie, menghapus cookie session dari browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghapus session dari server
session_destroy();

// Redirect ke page login
header('Location: login.php?message=Anda telah berhasil logout');
exit();
?>