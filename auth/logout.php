<?php
session_start();
require_once '../includes/functions.php';

// Hapus semua variabel sesi
$_SESSION = array();

// Jika ingin menghapus cookie sesi:
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan sesi
session_destroy();

// Redirect ke halaman login
header("Location: " . BASE_URL . "/auth/login.php");
exit();
?>