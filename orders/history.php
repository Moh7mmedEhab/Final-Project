<?php
if (session_status()===PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role'])) { header('Location: ../login.php?redirect=orders/history.php'); exit; }
$pageTitle = 'My Orders';
require_once __DIR__ . '/../includes/db.php';

$userId    = (int)($_SESSION['userId'] ?? 0);
$userEmail = '';
if ($userId) {
    $st = db()->prepare('SELECT email FROM users WHERE id=:id LIMIT 1');
    $st->execute(['id'=>$userId]);
    $userEmail = $st->fetchColumn() ?: '';
}

$st = db()->prepare(
    'SELECT * FROM orders WHERE user_id=:uid OR email=:em ORDER BY created_at DESC'
);
$st->execute(['uid'=>$userId,'em'=>$userEmail]);
$myOrders = $st->fetchAll();

$viewId = trim($_GET['view'] ?? '');
$detail = null;
if ($viewId) {
    foreach ($myOrders as $o) {
        if ($o['id']===$viewId) { $detail=$o; break; }
    }
    if (!$detail) { header('Location: history.php'); exit; }

    $st = db()->prepare('SELECT * FROM order_items WHERE order_id=:oid');
    $st->execute(['oid'=>$viewId]);
    $detail['items'] = $st->fetchAll();
}

$SC = [
    'pending'    =>['bg'=>'rgba(245,158,11,0.08)','border'=>'rgba(245,158,11,0.25)','text'=>'#f59e0b','icon'=>'bi-clock'],
    'processing' =>['bg'=>'rgba(79,156,249,0.08)', 'border'=>'rgba(79,156,249,0.25)','text'=>'#4f9cf9','icon'=>'bi-gear'],
    'shipped'    =>['bg'=>'rgba(79,156,249,0.08)', 'border'=>'rgba(79,156,249,0.25)','text'=>'#4f9cf9','icon'=>'bi-truck'],
    'delivered'  =>['bg'=>'rgba(34,197,94,0.08)',  'border'=>'rgba(34,197,94,0.25)', 'text'=>'#22c55e','icon'=>'bi-check-circle'],
    'cancelled'  =>['bg'=>'rgba(239,68,68,0.08)',  'border'=>'rgba(239,68,68,0.25)', 'text'=>'#ef4444','icon'=>'bi-x-circle'],
];
$STEPS       = ['pending','processing','shipped','delivered'];
$STEP_LABELS = ['pending'=>['label'=>'Order Placed','icon'=>'bi-receipt'],'processing'=>['label'=>'Processing','icon'=>'bi-gear'],'shipped'=>['label'=>'Shipped','icon'=>'bi-truck'],'delivered'=>['label'=>'Delivered','icon'=>'bi-check-circle-fill']];

include '../includes/header.php';
?>

<?php if ($detail):  ?>

<div class="page-header">
  <div class="breadcrumb">
    <a href="../index.php">Home</a><i class="bi bi-chevron-right" style="font-size:.7rem"></i>
    <a href="history.php">My Orders</a><i class="bi bi-chevron-right" style="font-size:.7rem"></i>
    <span><?php echo htmlspecialchars($detail['id']); ?></span>
  </div>
  <?php $sc=$SC[$detail['status']]??$SC['pending']; ?>
  <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
    <h1>Order <span style="color:var(--c-accent)"><?php echo htmlspecialchars($detail['id']); ?></span></h1>
    <span style="display:inline-flex;align-items:center;gap:6px;background:<?php echo $sc['bg']; ?>;border:1px solid <?php echo $sc['border']; ?>;color:<?php echo $sc['text']; ?>;padding:5px 14px;border-radius:20px;font-size:.82rem;font-weight:600">
      <i class="bi <?php echo $sc['icon']; ?>"></i> <?php echo ucfirst($detail['status']); ?>
    </span>
  </div>
  <p style="color:var(--c-muted);font-size:.875rem">Placed on <?php echo date('F j, Y \a\t H:i', strtotime($detail['created_at'])); ?></p>
</div>

<?php if ($detail['status']!=='cancelled'): $stepIdx=array_search($detail['status'],$STEPS); if($stepIdx===false)$stepIdx=0; ?>
<div style="background:var(--c-surface);border:1px solid var(--c-border);border-radius:var(--radius-lg);padding:28px 32px;margin-bottom:28px">
  <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:.9rem;margin-bottom:24px;text-transform:uppercase;letter-spacing:.5px;color:var(--c-muted)">Order Progress</div>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);position:relative">
    <div style="position:absolute;top:20px;left:12.5%;right:12.5%;height:3px;background:var(--c-border);border-radius:3px;z-index:0"></div>
    <div style="position:absolute;top:20px;left:12.5%;height:3px;background:var(--c-accent);border-radius:3px;z-index:1;width:<?php echo min(100,($stepIdx/3)*100); ?>%;transition:width .5s"></div>
    <?php foreach ($STEPS as $idx=>$step): $done=$idx<=$stepIdx; $cur=$idx===$stepIdx; $info=$STEP_LABELS[$step]; ?>
    <div style="display:flex;flex-direction:column;align-items:center;gap:10px;position:relative;z-index:2">
      <div style="width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;<?php echo $done?'background:var(--c-accent);color:white;box-shadow:0 0 0 4px rgba(255,107,53,0.15)':'background:var(--c-surface2);color:var(--c-muted);border:2px solid var(--c-border)'; ?>">
        <i class="bi <?php echo $info['icon']; ?>"></i>
      </div>
      <div style="text-align:center">
        <div style="font-size:.78rem;font-weight:<?php echo $cur?'700':'500'; ?>;color:<?php echo $done?'var(--c-text)':'var(--c-muted)'; ?>"><?php echo $info['label']; ?></div>
        <?php if ($cur): ?><div style="font-size:.7rem;color:var(--c-accent);margin-top:2px">Current</div><?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php else: ?>
<div style="background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.2);border-radius:var(--radius-lg);padding:20px 24px;margin-bottom:28px;display:flex;align-items:center;gap:12px">
  <i class="bi bi-x-circle" style="color:var(--c-danger);font-size:1.4rem"></i>
  <div><div style="font-weight:600;color:var(--c-danger)">Order Cancelled</div><div style="font-size:.82rem;color:var(--c-muted)">This order has been cancelled.</div></div>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">
  <div style="display:flex;flex-direction:column;gap:20px">
    <div class="card">
      <div class="card-header"><i class="bi bi-box-seam"></i> Your Items</div>
      <?php foreach ($detail['items'] as $item): ?>
      <div style="display:flex;align-items:center;gap:16px;padding:16px 20px;border-bottom:1px solid var(--c-border)">
        <img src="<?php echo htmlspecialchars($item['img']); ?>" style="width:64px;height:64px;border-radius:10px;object-fit:cover;background:var(--c-surface2);flex-shrink:0" onerror="this.src='https://via.placeholder.com/64'">
        <div style="flex:1;min-width:0">
          <div style="font-weight:600;font-size:.9rem;margin-bottom:3px"><?php echo htmlspecialchars($item['name']); ?></div>
          <div style="font-size:.78rem;color:var(--c-muted)">$<?php echo number_format($item['price'],2); ?> × <?php echo $item['qty']; ?></div>
        </div>
        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:1rem;white-space:nowrap">$<?php echo number_format($item['price']*$item['qty'],2); ?></div>
      </div>
      <?php endforeach; ?>
      <div style="padding:16px 20px">
        <div style="display:flex;justify-content:space-between;font-size:.85rem;color:var(--c-muted);padding:4px 0"><span>Subtotal</span><span style="color:var(--c-text)">$<?php echo number_format($detail['subtotal'],2); ?></span></div>
        <?php if ($detail['discount']>0): ?>
        <div style="display:flex;justify-content:space-between;font-size:.85rem;padding:4px 0"><span style="color:var(--c-success)">Discount<?php echo $detail['coupon_code']?' ('.htmlspecialchars($detail['coupon_code']).')':''; ?></span><span style="color:var(--c-success)">-$<?php echo number_format($detail['discount'],2); ?></span></div>
        <?php endif; ?>
        <div style="display:flex;justify-content:space-between;font-size:.85rem;color:var(--c-muted);padding:4px 0"><span>Shipping</span><span><?php echo $detail['shipping_fee']==0?'<span style="color:var(--c-success)">Free</span>':'$'.number_format($detail['shipping_fee'],2); ?></span></div>
        <div style="display:flex;justify-content:space-between;font-family:'Syne',sans-serif;font-weight:800;font-size:1.1rem;padding:12px 0 0;border-top:1px solid var(--c-border);margin-top:6px"><span>Total</span><span style="color:var(--c-accent)">$<?php echo number_format($detail['total'],2); ?></span></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><i class="bi bi-geo-alt"></i> Delivery Address</div>
      <div class="card-body" style="line-height:1.8;color:var(--c-muted);font-size:.9rem">
        <strong style="color:var(--c-text)"><?php echo htmlspecialchars($detail['first_name'].' '.$detail['last_name']); ?></strong><br>
        <?php echo htmlspecialchars($detail['address']); ?><br>
        <?php echo htmlspecialchars($detail['city']); ?><?php echo $detail['state']?', '.htmlspecialchars($detail['state']):''; ?> <?php echo htmlspecialchars($detail['zip']); ?><br>
        <?php echo htmlspecialchars($detail['country']); ?>
      </div>
    </div>
  </div>

  <div>
    <div class="card">
      <div class="card-header"><i class="bi bi-info-circle"></i> Order Details</div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:12px">
        <?php foreach ([['Order ID',htmlspecialchars($detail['id']),'var(--c-accent)'],['Date',date('M j, Y',strtotime($detail['created_at'])),null],['Payment',ucwords(str_replace('_',' ',$detail['payment_method']??'card')),null],['Status',ucfirst($detail['status']),$sc['text']],['Total','$'.number_format($detail['total'],2),'var(--c-accent)']] as [$l,$v,$c]): ?>
        <div style="display:flex;justify-content:space-between;font-size:.85rem">
          <span style="color:var(--c-muted)"><?php echo $l; ?></span>
          <span style="font-weight:600<?php echo $c?";color:$c":''; ?>"><?php echo $v; ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <a href="history.php" class="btn btn-ghost btn-full" style="margin-top:14px"><i class="bi bi-arrow-left"></i> Back to My Orders</a>
    <a href="../products.php" class="btn btn-primary btn-full" style="margin-top:10px"><i class="bi bi-bag"></i> Shop Again</a>
  </div>
</div>

<?php else:  ?>

<div class="page-header">
  <div class="breadcrumb"><a href="../index.php">Home</a><i class="bi bi-chevron-right" style="font-size:.7rem"></i><span>My Orders</span></div>
  <h1>My Orders</h1>
  <p>Hi <strong style="color:var(--c-accent)"><?php echo htmlspecialchars($_SESSION['user']??''); ?></strong> — here's your order history.</p>
</div>

<?php if (empty($myOrders)): ?>
<div class="empty-state">
  <div class="empty-icon"><i class="bi bi-bag-x"></i></div>
  <div class="empty-title">No orders yet</div>
  <div class="empty-subtitle">Once you place an order it'll appear here.</div>
  <a href="../products.php" class="btn btn-primary btn-lg" style="margin-top:8px"><i class="bi bi-bag"></i> Start Shopping</a>
</div>
<?php else:
  $totalSpent     = array_sum(array_column($myOrders,'total'));
  $activeOrders   = count(array_filter($myOrders,fn($o)=>!in_array($o['status'],['delivered','cancelled'])));
  $deliveredCount = count(array_filter($myOrders,fn($o)=>$o['status']==='delivered'));
?>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1px;background:var(--c-border);border:1px solid var(--c-border);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:32px">
  <?php foreach ([['bi-receipt',count($myOrders),'Total Orders'],['bi-currency-dollar','$'.number_format($totalSpent,2),'Total Spent'],['bi-truck',$activeOrders,'Active'],['bi-check-circle',$deliveredCount,'Delivered']] as [$icon,$val,$label]): ?>
  <div style="background:var(--c-surface);padding:20px 18px;display:flex;align-items:center;gap:12px">
    <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,107,53,0.1);display:flex;align-items:center;justify-content:center;color:var(--c-accent);font-size:1.1rem;flex-shrink:0"><i class="bi <?php echo $icon; ?>"></i></div>
    <div>
      <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:1.1rem"><?php echo $val; ?></div>
      <div style="font-size:.75rem;color:var(--c-muted)"><?php echo $label; ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div style="display:flex;flex-direction:column;gap:16px">
  <?php foreach ($myOrders as $o):
    $sc = $SC[$o['status']]??$SC['pending'];
    $stepIdx = array_search($o['status'],$STEPS); if($stepIdx===false)$stepIdx=-1;

    $ist = db()->prepare('SELECT * FROM order_items WHERE order_id=:oid LIMIT 3');
    $ist->execute(['oid'=>$o['id']]);
    $previewItems = $ist->fetchAll();
    $itemCount = db()->prepare('SELECT SUM(qty) FROM order_items WHERE order_id=:oid');
    $itemCount->execute(['oid'=>$o['id']]);
    $totalQty = (int)$itemCount->fetchColumn();
  ?>
  <div style="background:var(--c-surface);border:1px solid var(--c-border);border-radius:var(--radius-lg);overflow:hidden;transition:border-color .2s"
    onmouseover="this.style.borderColor='rgba(255,107,53,0.3)'" onmouseout="this.style.borderColor='var(--c-border)'">

    <div style="padding:16px 20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border-bottom:1px solid var(--c-border)">
      <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
        <?php foreach ([['Order ID','font-family:monospace;font-weight:700;color:var(--c-accent)',htmlspecialchars($o['id'])],['Date','font-size:.875rem;font-weight:500',date('M j, Y',strtotime($o['created_at']))],['Total',"font-family:'Syne',sans-serif;font-weight:700",'$'.number_format($o['total'],2)]] as [$lbl,$style,$val]): ?>
        <div>
          <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;color:var(--c-muted);margin-bottom:2px"><?php echo $lbl; ?></div>
          <div style="<?php echo $style; ?>"><?php echo $val; ?></div>
        </div>
        <div style="width:1px;height:32px;background:var(--c-border)"></div>
        <?php endforeach; ?>
      </div>
      <div style="display:flex;align-items:center;gap:10px">
        <span style="display:inline-flex;align-items:center;gap:6px;background:<?php echo $sc['bg']; ?>;border:1px solid <?php echo $sc['border']; ?>;color:<?php echo $sc['text']; ?>;padding:5px 12px;border-radius:20px;font-size:.78rem;font-weight:600">
          <i class="bi <?php echo $sc['icon']; ?>"></i> <?php echo ucfirst($o['status']); ?>
        </span>
        <a href="history.php?view=<?php echo urlencode($o['id']); ?>" class="btn btn-ghost btn-sm"><i class="bi bi-eye"></i> Details</a>
      </div>
    </div>

    <?php if ($o['status']!=='cancelled' && $stepIdx>=0): ?>
    <div style="padding:12px 20px;background:var(--c-surface2);border-bottom:1px solid var(--c-border)">
      <div style="display:flex;align-items:center">
        <?php foreach ($STEPS as $idx=>$step): $done=$idx<=$stepIdx; $isLast=$idx===count($STEPS)-1; $info=$STEP_LABELS[$step]; ?>
        <div style="display:flex;align-items:center;flex:<?php echo $isLast?'0':'1'; ?>">
          <div style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.75rem;flex-shrink:0;<?php echo $done?'background:var(--c-accent);color:white':'background:var(--c-surface);color:var(--c-muted);border:2px solid var(--c-border)'; ?>"><i class="bi <?php echo $info['icon']; ?>"></i></div>
          <?php if (!$isLast): ?><div style="flex:1;height:3px;<?php echo ($done&&$idx<$stepIdx)?'background:var(--c-accent)':'background:var(--c-border)'; ?>"></div><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div style="padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
      <div style="display:flex;gap:8px;align-items:center">
        <?php foreach ($previewItems as $item): ?>
        <div style="position:relative" title="<?php echo htmlspecialchars($item['name']); ?>">
          <img src="<?php echo htmlspecialchars($item['img']); ?>" style="width:52px;height:52px;border-radius:8px;object-fit:cover;background:var(--c-surface2);border:2px solid var(--c-border)" onerror="this.src='https://via.placeholder.com/52'">
          <?php if ($item['qty']>1): ?><span style="position:absolute;top:-4px;right:-4px;background:var(--c-accent);color:white;font-size:.6rem;font-weight:700;width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center">×<?php echo $item['qty']; ?></span><?php endif; ?>
        </div>
        <?php endforeach; ?>
        <span style="font-size:.8rem;color:var(--c-muted);margin-left:4px"><?php echo $totalQty; ?> item(s)</span>
      </div>
      <a href="history.php?view=<?php echo urlencode($o['id']); ?>" class="btn btn-primary btn-sm">View Order <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
