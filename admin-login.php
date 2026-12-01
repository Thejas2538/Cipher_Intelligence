<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_id'])) { header('Location: admin-feedback.php'); exit; }
if (empty($_SESSION['admin_login_csrf'])) $_SESSION['admin_login_csrf'] = bin2hex(random_bytes(32));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if (!hash_equals($_SESSION['admin_login_csrf'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Refresh the page and try again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, password FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            unset($_SESSION['admin_login_csrf']);
            header('Location: admin-feedback.php'); exit;
        }
        $error = 'Incorrect administrator email or password.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login | Cipher Intelligence</title><link href="css/style.css" rel="stylesheet"><style>
.admin-auth{max-width:520px;margin:50px auto;padding:28px;background:#17191d;border:1px solid #34383f;border-radius:12px}.admin-auth label{display:block;margin:15px 0 6px}.admin-auth input{width:100%;padding:12px;background:#0e1013;border:1px solid #444;color:#fff;border-radius:6px}.admin-auth button{margin-top:20px;width:100%;cursor:pointer}.error{color:#ff7777}.auth-links{margin-top:18px}
</style></head><body><header class="site-header"><a class="brand" href="index.html"><span class="brand-mark">C</span>CIPHER <b>INTELLIGENCE</b></a><nav><a href="index.html">Home</a><a href="login.php">Investigator Login</a></nav></header><main><section class="admin-auth"><p class="eyebrow">RESTRICTED PERSONNEL ACCESS</p><h1>Administrator <span>login.</span></h1><?php if ($error): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?><form method="post" autocomplete="off"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['admin_login_csrf'], ENT_QUOTES, 'UTF-8') ?>"><label>Admin email</label><input type="email" name="email" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button class="button" type="submit">Access admin dashboard →</button></form><p class="auth-links"><a class="text-link" href="index.html">Return to website</a></p></section></main></body></html>
