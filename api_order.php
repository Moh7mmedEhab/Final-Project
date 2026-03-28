<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/includes/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$body = json_decode(file_get_contents('php://input'), true);

if (!$body) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

foreach (['first_name', 'last_name', 'email', 'address', 'city', 'zip', 'country', 'items'] as $field) {
    if (empty($body[$field])) {
        echo json_encode(['success' => false, 'message' => "Missing: {$field}"]);
        exit;
    }
}

$items = $body['items'];

if (!is_array($items) || count($items) === 0) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

$subtotal = 0;

foreach ($items as $item) {
    $subtotal += (float) ($item['price'] ?? 0) * (int) ($item['qty'] ?? 1);
}

$discount    = 0;
$couponCode  = '';
$couponLabel = '';
$raw         = strtoupper(trim($body['coupon'] ?? ''));

if ($raw) {
    $st = db()->prepare('SELECT * FROM coupons WHERE code = :c AND active = 1 LIMIT 1');
    $st->execute(['c' => $raw]);
    $coupon = $st->fetch();

    if ($coupon) {
        $couponCode  = $coupon['code'];
        $couponLabel = $coupon['type'] === 'percent'
            ? $coupon['discount'] . '% off'
            : '$' . $coupon['discount'] . ' off';
        $discount = $coupon['type'] === 'percent'
            ? round($subtotal * $coupon['discount'] / 100, 2)
            : round(min($coupon['discount'], $subtotal), 2);
    }
}

$shipping = $subtotal >= 50 ? 0 : 4.99;
$total    = max(0, round($subtotal - $discount + $shipping, 2));
$orderId  = 'PC-' . strtoupper(substr(md5(uniqid()), 0, 8));

$userId   = $_SESSION['userId'] ?? null;
$userName = $_SESSION['user']   ?? null;

$pdo = db();
$pdo->beginTransaction();

try {

    $st = $pdo->prepare('
        INSERT INTO orders (
            id, user_id, user_name,
            first_name, last_name, email, phone,
            address, city, state, zip, country,
            payment_method, coupon_code, coupon_label,
            subtotal, discount, shipping_fee, total, status
        ) VALUES (
            :id, :uid, :uname,
            :fn, :ln, :em, :ph,
            :addr, :city, :state, :zip, :country,
            :pm, :cc, :cl,
            :sub, :disc, :ship, :total, "pending"
        )
    ');

    $st->execute([
        'id'     => $orderId,
        'uid'    => $userId,
        'uname'  => $userName,
        'fn'     => htmlspecialchars(trim($body['first_name'])),
        'ln'     => htmlspecialchars(trim($body['last_name'])),
        'em'     => htmlspecialchars(trim($body['email'])),
        'ph'     => htmlspecialchars(trim($body['phone'] ?? '')),
        'addr'   => htmlspecialchars(trim($body['address'])),
        'city'   => htmlspecialchars(trim($body['city'])),
        'state'  => htmlspecialchars(trim($body['state'] ?? '')),
        'zip'    => htmlspecialchars(trim($body['zip'])),
        'country'=> htmlspecialchars(trim($body['country'])),
        'pm'     => htmlspecialchars(trim($body['payment_method'] ?? 'card')),
        'cc'     => $couponCode  ?: null,
        'cl'     => $couponLabel ?: null,
        'sub'    => $subtotal,
        'disc'   => $discount,
        'ship'   => $shipping,
        'total'  => $total,
    ]);

    $si = $pdo->prepare('
        INSERT INTO order_items (order_id, product_id, name, price, qty, img)
        VALUES (:oid, :pid, :name, :price, :qty, :img)
    ');

    foreach ($items as $item) {
        $si->execute([
            'oid'   => $orderId,
            'pid'   => (int) ($item['id'] ?? 0) ?: null,
            'name'  => htmlspecialchars($item['name'] ?? ''),
            'price' => (float) ($item['price'] ?? 0),
            'qty'   => (int) ($item['qty'] ?? 1),
            'img'   => htmlspecialchars($item['img'] ?? ''),
        ]);
    }

    $pdo->commit();

    echo json_encode(['success' => true, 'orderId' => $orderId, 'total' => $total]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Order failed. Please try again.']);
}
