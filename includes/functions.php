<?php
// Tentukan Base URL Aplikasi
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
define('BASE_URL', $protocol . '://' . $host);

function url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset($path = '')
{
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function has_role($roles)
{
    if (!is_logged_in())
        return false;
    $user_role = $_SESSION['role'];
    if (is_array($roles)) {
        return in_array($user_role, $roles);
    }
    return $user_role === $roles;
}
?>