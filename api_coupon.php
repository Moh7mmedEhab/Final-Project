<?php

header('Content-Type: application/json');

require_once __DIR__ . '/includes/db.php';

$code = strtoupper(trim($_GET['code'] ?? ''));

if (!$code) {
    echo json_encode(['valid' => false, 'message' => 'Enter a coupon code']);
    exit;
}

$st = db()->prepare('SELECT * FROM coupons WHERE code = :c AND active = 1 LIMIT 1');
$st->execute(['c' => $code]);
$coupon = $st->fetch();

if (!$coupon) {
    echo json_encode(['valid' => false, 'message' => 'Invalid or expired coupon code']);
    exit;
}

$label = $coupon['type'] === 'percent'
    ? $coupon['discount'] . '% Off'
    : '$' . $coupon['discount'] . ' Off';

echo json_encode([
    'valid'    => true,
    'code'     => $coupon['code'],
    'discount' => (float) $coupon['discount'],
    'type'     => $coupon['type'],
    'label'    => $label,
]);
