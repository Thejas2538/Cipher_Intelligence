<?php
// Shared guard for administrator-only pages.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';

function require_admin() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: admin-login.php');
        exit;
    }
}

function current_admin($pdo) {
    if (empty($_SESSION['admin_id'])) return null;
    $stmt = $pdo->prepare('SELECT id, name, email FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}
?>
