<?php

session_start();

if (isset($_SESSION['role'])) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Register';

require_once __DIR__ . '/includes/db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']       ?? '';
    $confirm  = $_POST['confirm']        ?? '';

    if (!$username || !$name || !$email || !$password) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 4) {
        $error = 'Password must be at least 4 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $st = db()->prepare('SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1');
        $st->execute(['u' => $username, 'e' => $email]);

        if ($st->fetch()) {
            $error = 'Username or email already taken.';
        } else {
            $st = db()->prepare(
                'INSERT INTO users (username, name, email, password, role) VALUES (:u, :n, :e, :p, "user")'
            );
            $st->execute([
                'u' => $username,
                'n' => $name,
                'e' => $email,
                'p' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $success = 'Account created! You can now sign in.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — PrimeCart</title>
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
                <a href="login.php" class="btn-nav-link btn-nav-ghost">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-logo">Prime<span>Cart</span></div>
        <div class="auth-tagline">Create your account to start shopping</div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i>
                <?php echo htmlspecialchars($success); ?>
                <a href="login.php" style="color:var(--c-success);font-weight:600;margin-left:8px">Sign in →</a>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>

            <form method="POST" novalidate>

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="John Doe"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label">Username *</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="johndoe"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="john@example.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required>
                </div>

                <div class="form-group" style="position:relative">
                    <label class="form-label">
                        Password *
                        <span style="color:var(--c-muted);font-weight:400">(min. 4 chars)</span>
                    </label>
                    <input
                        type="password"
                        name="password"
                        id="passField"
                        class="form-control"
                        placeholder="Create a password"
                        required>
                    <button
                        type="button"
                        onclick="const f=document.getElementById('passField');f.type=f.type==='password'?'text':'password'"
                        style="position:absolute;right:12px;top:34px;background:none;border:none;color:var(--c-muted);cursor:pointer;font-size:1rem">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <div class="form-group">
                    <label class="form-label">Confirm Password *</label>
                    <input
                        type="password"
                        name="confirm"
                        class="form-control"
                        placeholder="Repeat your password"
                        required>
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px">
                    <i class="bi bi-person-plus"></i> Create Account
                </button>

            </form>

        <?php endif; ?>

        <div style="text-align:center;margin-top:18px;font-size:.85rem;color:var(--c-muted)">
            Already have an account?
            <a href="login.php" style="color:var(--c-accent);text-decoration:none;font-weight:500">Sign in</a>
        </div>

    </div>
</div>

<div id="toast-container"></div>
<script src="assets/js/cart.js"></script>

</body>
</html>
