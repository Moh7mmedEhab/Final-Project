<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once '../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);

if (!$id) {
    header('Location: products.php');
    exit;
}

$st = db()->prepare('DELETE FROM products WHERE id = :id');
$st->execute(['id' => $id]);

header('Location: products.php?deleted=1');
exit;
