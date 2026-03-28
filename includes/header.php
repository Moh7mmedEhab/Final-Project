<?php

if (session_status() === PHP_SESSION_NONE) session_start();

$scriptPath = $_SERVER['PHP_SELF'] ?? '';
$isAdmin    = strpos($scriptPath, '/admin/')  !== false;
$isSubDir   = $isAdmin || strpos($scriptPath, '/orders/') !== false;
$base       = $isSubDir ? '../' : '';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $base . 'index.php');
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');

function navActive($page) {
    global $currentPage;
    return $currentPage === $page ? 'active' : '';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Prime Cart' : 'Prime Cart'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
    <meta name="base-url" content="<?php echo $base; ?>">
</head>
<body>

<nav class="site-nav">
    <div class="nav-inner">

        <a class="nav-brand" href="<?php echo $base; ?>index.php">Prime<span>Cart</span></a>

        <ul class="nav-links">
            <li><a href="<?php echo $base; ?>index.php"    class="<?php echo navActive('index'); ?>">Home</a></li>
            <li><a href="<?php echo $base; ?>products.php" class="<?php echo navActive('products'); ?>">Products</a></li>
            <li><a href="<?php echo $base; ?>about.php"    class="<?php echo navActive('about'); ?>">About</a></li>
            <li><a href="<?php echo $base; ?>contact.php"  class="<?php echo navActive('contact'); ?>">Contact</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="<?php echo $base; ?>admin/index.php" style="color:var(--c-accent)">Dashboard</a></li>
            <?php endif; ?>
        </ul>

        <ul class="nav-right">
            <?php if (isset($_SESSION['user'])): ?>
                <li class="nav-user-info">
                    Hi, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>
                </li>
            <?php endif; ?>

            <li>
                <a class="nav-cart-btn" href="<?php echo $base; ?>cart.php">
                    <i class="bi bi-cart3"></i>
                    <span>Cart</span>
                    <span id="cartCount" style="display:none">0</span>
                </a>
            </li>

            <?php if (isset($_SESSION['role'])): ?>
                <li>
                    <a href="<?php echo $base; ?>orders/history.php"
                        style="font-size:.85rem;font-weight:500;color:var(--c-muted);text-decoration:none;padding:6px 12px;border-radius:8px;transition:all .2s;white-space:nowrap"
                        onmouseover="this.style.color='var(--c-text)';this.style.background='var(--c-surface2)'"
                        onmouseout="this.style.color='var(--c-muted)';this.style.background='transparent'">
                        My Orders
                    </a>
                </li>
                <li>
                    <a href="?logout=1" class="btn-nav-link btn-nav-ghost">
                        <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="<?php echo $base; ?>login.php" class="btn-nav-link btn-nav-primary">
                        <i class="bi bi-person"></i> <span>Login</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <button class="nav-toggler" id="navToggler" aria-label="Toggle menu">
            <i class="bi bi-list"></i>
        </button>

    </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
    <a href="<?php echo $base; ?>index.php">Home</a>
    <a href="<?php echo $base; ?>products.php">Products</a>
    <a href="<?php echo $base; ?>about.php">About</a>
    <a href="<?php echo $base; ?>contact.php">Contact</a>
    <a href="<?php echo $base; ?>cart.php">Cart</a>
    <?php if (isset($_SESSION['role'])): ?>
        <a href="<?php echo $base; ?>orders/history.php">My Orders</a>
    <?php endif; ?>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="<?php echo $base; ?>admin/index.php">Dashboard</a>
    <?php endif; ?>
    <?php if (isset($_SESSION['role'])): ?>
        <a href="?logout=1" style="color:var(--c-danger)">Logout</a>
    <?php else: ?>
        <a href="<?php echo $base; ?>login.php">Login</a>
        <a href="<?php echo $base; ?>register.php">Register</a>
    <?php endif; ?>
</div>

<main>
