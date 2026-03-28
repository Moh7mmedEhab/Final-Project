<?php

session_start();

if (isset($_SESSION['role'])) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Login';

require_once __DIR__ . '/includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password']       ?? '';

    if ($username && $password) {
        $st = db()->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $st->execute(['u' => $username]);
        $user = $st->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['role']   = $user['role'];
            $_SESSION['user']   = $user['name'] ?: $user['username'];
            $_SESSION['userId'] = $user['id'];

            $redirect = isset($_GET['redirect'])
                ? urldecode($_GET['redirect'])
                : ($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');

            header('Location: ' . $redirect);
            exit;
        }

        $error = 'Invalid username or password.';
    } else {
        $error = 'Please fill in all fields.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PrimeCart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="base-url" content="">
</head>
<body>

<nav class="site-nav">
    <div class="nav-inner">
        <a class="nav-brand" href="index.php">Prime<span>Cart</span></a>
        <ul class="nav-right">
            <li>
                <a href="index.php" class="btn-nav-link btn-nav-ghost">
                    <i class="bi bi-arrow-left"></i> Back to Shop
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-logo">Prime<span>Cart</span></div>
        <div class="auth-tagline">Welcome back — sign in to your account</div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>

            <div class="form-group">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter username"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                    required
                    autofocus>
            </div>

            <div class="form-group" style="position:relative">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    id="passField"
                    class="form-control"
                    placeholder="Enter password"
                    required>
                <button
                    type="button"
                    onclick="const f=document.getElementById('passField');f.type=f.type==='password'?'text':'password'"
                    style="position:absolute;right:12px;top:34px;background:none;border:none;color:var(--c-muted);cursor:pointer;font-size:1rem">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </button>

        </form>

        <div style="text-align:center;margin-top:18px;font-size:.85rem;color:var(--c-muted)">
            Don't have an account?
            <a href="register.php" style="color:var(--c-accent);text-decoration:none;font-weight:500">Register</a>
        </div>

    </div>
</div>

<div id="toast-container"></div>
<script src="assets/js/cart.js"></script>

</body>
</html>
