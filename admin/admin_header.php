<?php

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../login.php');
    exit;
}

$currentAdmin = basename($_SERVER['PHP_SELF'], '.php');

function adminActive($page) {
    global $currentAdmin;
    return $currentAdmin === $page ? 'active' : '';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Admin' : 'Admin Panel'; ?> | PrimeCart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="base-url" content="../">
</head>
<body>

<nav class="site-nav">
    <div class="nav-inner">

        <a class="nav-brand" href="../index.php">Prime<span>Cart</span></a>

        <span style="font-size:.75rem;color:var(--c-muted);background:rgba(255,107,53,0.1);padding:4px 10px;border-radius:20px;border:1px solid rgba(255,107,53,0.2);white-space:nowrap">
            <i class="bi bi-shield-lock" style="color:var(--c-accent)"></i> Admin Panel
        </span>

        <ul class="nav-right">
            <li style="font-size:.82rem;color:var(--c-muted)">
                <i class="bi bi-person-circle" style="color:var(--c-accent)"></i>
                <?php echo htmlspecialchars($_SESSION['user'] ?? 'Admin'); ?>
            </li>
            <li>
                <a href="../index.php" class="btn-nav-link btn-nav-ghost" style="font-size:.82rem">
                    <i class="bi bi-shop"></i> View Store
                </a>
            </li>
            <li>
                <a href="?logout=1" class="btn-nav-link btn-nav-ghost" style="font-size:.82rem">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>

    </div>
</nav>

<div class="admin-layout">

    <aside class="admin-sidebar">

        <div class="admin-sidebar-label">Main Menu</div>

        <a href="index.php"      class="admin-nav-item <?php echo adminActive('index'); ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="orders.php"     class="admin-nav-item <?php echo adminActive('orders'); ?>">
            <i class="bi bi-receipt"></i> Orders
        </a>
        <a href="products.php"   class="admin-nav-item <?php echo adminActive('products'); ?>">
            <i class="bi bi-box-seam"></i> Products
        </a>
        <a href="add.php"        class="admin-nav-item <?php echo adminActive('add'); ?>">
            <i class="bi bi-plus-circle"></i> Add Product
        </a>
        <a href="categories.php" class="admin-nav-item <?php echo adminActive('categories'); ?>">
            <i class="bi bi-grid"></i> Categories
        </a>
        <a href="coupons.php"    class="admin-nav-item <?php echo adminActive('coupons'); ?>">
            <i class="bi bi-ticket-perforated"></i> Coupons
        </a>
        <a href="users.php"      class="admin-nav-item <?php echo adminActive('users'); ?>">
            <i class="bi bi-people"></i> Users
        </a>

        <div style="height:1px;background:var(--c-border);margin:12px 0"></div>

        <div class="admin-sidebar-label">Store</div>

        <a href="../index.php"    class="admin-nav-item">
            <i class="bi bi-house"></i> Homepage
        </a>
        <a href="../products.php" class="admin-nav-item">
            <i class="bi bi-shop"></i> Shop
        </a>

    </aside>

    <div class="admin-content">
