<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($count > 0) {
    header('Location: admin-login.php');
    exit;
}
if (empty($_SESSION['admin_setup_csrf'])) $_SESSION['admin_setup_csrf'] = bin2hex(random_bytes(32));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if (!hash_equals($_SESSION['admin_setup_csrf'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Refresh the page and try again.';
    } elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $error = 'Enter a name, valid email and password with at least 10 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO admins (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$pdo->lastInsertId();
            unset($_SESSION['admin_setup_csrf']);
            header('Location: admin-feedback.php');
            exit;
        } catch (PDOException $e) {
            error_log('Admin setup failed: ' . $e->getMessage());
            $error = 'Could not create administrator. The email may already be in use.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Setup | Cipher Intelligence</title><link href="css/style.css" rel="stylesheet"><style>
.admin-auth{max-width:520px;margin:50px auto;padding:28px;background:#17191d;border:1px solid #34383f;border-radius:12px}.admin-auth label{display:block;margin:15px 0 6px}.admin-auth input{width:100%;padding:12px;background:#0e1013;border:1px solid #444;color:#fff;border-radius:6px}.admin-auth button{margin-top:20px;width:100%;cursor:pointer}.error{color:#ff7777}.notice{color:#c8c8c8;line-height:1.6}
</style></head><body><header class="site-header"><a class="brand" href="index.html"><span class="brand-mark">C</span>CIPHER <b>INTELLIGENCE</b></a><nav><a href="index.html">Home</a><a href="admin-login.php">Admin Login</a></nav></header><main><section class="admin-auth"><p class="eyebrow">FIRST-TIME CONFIGURATION</p><h1>Create <span>administrator.</span></h1><p class="notice">Create the first administrator account. This setup page automatically closes after an admin account is created.</p><?php if ($error): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?><form method="post" autocomplete="off"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['admin_setup_csrf'], ENT_QUOTES, 'UTF-8') ?>"><label>Admin name</label><input name="name" maxlength="100" required autocomplete="name"><label>Admin email</label><input type="email" name="email" maxlength="190" required autocomplete="email"><label>Password (minimum 10 characters)</label><input type="password" name="password" minlength="10" required autocomplete="new-password"><button class="button" type="submit">Create admin account →</button></form></section></main></body></html>
