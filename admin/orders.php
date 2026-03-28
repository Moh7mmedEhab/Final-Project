<?php
$pageTitle='Orders'; include 'admin_header.php'; require_once '../includes/db.php';

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['update_status'])){
    $oid=$_POST['order_id']??''; $status=$_POST['status']??'';
    $allowed=['pending','processing','shipped','delivered','cancelled'];
    if($oid&&in_array($status,$allowed)){
        $st=db()->prepare('UPDATE orders SET status=:s WHERE id=:id'); $st->execute(['s'=>$status,'id'=>$oid]);
        header('Location: orders.php?updated='.urlencode($oid)); exit;
    }
}

if(isset($_GET['del'])){
    $st=db()->prepare('DELETE FROM orders WHERE id=:id'); $st->execute(['id'=>$_GET['del']]);
    header('Location: orders.php?deleted=1'); exit;
}

$filterStatus=trim($_GET['status']??''); $filterSearch=trim($_GET['q']??''); $viewId=trim($_GET['view']??'');

$detail=null;
if($viewId){
    $st=db()->prepare('SELECT * FROM orders WHERE id=:id LIMIT 1'); $st->execute(['id'=>$viewId]);
    $detail=$st->fetch();
    if(!$detail){header('Location: orders.php');exit;}
    $st=db()->prepare('SELECT * FROM order_items WHERE order_id=:oid'); $st->execute(['oid'=>$viewId]);
    $detail['items']=$st->fetchAll();
}

$sql='SELECT * FROM orders WHERE 1=1';
$params=[];
if($filterStatus){$sql.=' AND status=:st';$params['st']=$filterStatus;}
if($filterSearch){$sql.=' AND (id LIKE :q OR email LIKE :q OR CONCAT(first_name," ",last_name) LIKE :q)';$params['q']="%$filterSearch%";}
$sql.=' ORDER BY created_at DESC';
$st=db()->prepare($sql); $st->execute($params); $orders=$st->fetchAll();

$totalOrders  =db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$totalRevenue =db()->query('SELECT COALESCE(SUM(total),0) FROM orders')->fetchColumn();
$pendingCount =db()->query('SELECT COUNT(*) FROM orders WHERE status="pending"')->fetchColumn();
$deliveredCount=db()->query('SELECT COUNT(*) FROM orders WHERE status="delivered"')->fetchColumn();

$SC=['pending'=>'badge-warning','processing'=>'badge-info','shipped'=>'badge-info','delivered'=>'badge-success','cancelled'=>'badge-danger'];
$SI=['pending'=>'bi-clock','processing'=>'bi-gear','shipped'=>'bi-truck','delivered'=>'bi-check-circle','cancelled'=>'bi-x-circle'];
?>

<?php if($detail): ?>
<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;flex-wrap:wrap">
  <a href="orders.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
  <div class="admin-page-title" style="margin:0">Order <span style="color:var(--c-accent)"><?php echo htmlspecialchars($detail['id']); ?></span></div>
  <span class="badge <?php echo $SC[$detail['status']]??'badge-info'; ?>" style="font-size:.8rem;padding:5px 12px"><i class="bi <?php echo $SI[$detail['status']]??'bi-circle'; ?>"></i> <?php echo ucfirst($detail['status']); ?></span>
</div>
<?php if(isset($_GET['updated'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Status updated.</div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">
  <div style="display:flex;flex-direction:column;gap:20px">
    <div class="card">
      <div class="card-header"><i class="bi bi-box-seam"></i> Order Items</div>
      <?php foreach($detail['items'] as $item): ?>
      <div style="display:flex;align-items:center;gap:14px;padding:16px 20px;border-bottom:1px solid var(--c-border)">
        <img src="<?php echo htmlspecialchars($item['img']); ?>" style="width:56px;height:56px;border-radius:8px;object-fit:cover;background:var(--c-surface2)" onerror="this.src='https://via.placeholder.com/56'">
        <div style="flex:1;min-width:0"><div style="font-weight:600;font-size:.9rem"><?php echo htmlspecialchars($item['name']); ?></div><div style="font-size:.78rem;color:var(--c-muted)">Qty: <?php echo $item['qty']; ?> × $<?php echo number_format($item['price'],2); ?></div></div>
        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:1rem;white-space:nowrap">$<?php echo number_format($item['price']*$item['qty'],2); ?></div>
      </div>
      <?php endforeach; ?>
      <div style="padding:16px 20px">
        <div style="display:flex;justify-content:space-between;font-size:.875rem;color:var(--c-muted);padding:4px 0"><span>Subtotal</span><span>$<?php echo number_format($detail['subtotal'],2); ?></span></div>
        <?php if($detail['discount']>0): ?><div style="display:flex;justify-content:space-between;font-size:.875rem;color:var(--c-success);padding:4px 0"><span>Discount<?php echo $detail['coupon_code']?' ('.htmlspecialchars($detail['coupon_code']).')':''; ?></span><span>-$<?php echo number_format($detail['discount'],2); ?></span></div><?php endif; ?>
        <div style="display:flex;justify-content:space-between;font-size:.875rem;color:var(--c-muted);padding:4px 0"><span>Shipping</span><span><?php echo $detail['shipping_fee']==0?'<span style="color:var(--c-success)">Free</span>':'$'.number_format($detail['shipping_fee'],2); ?></span></div>
        <div style="display:flex;justify-content:space-between;font-family:'Syne',sans-serif;font-weight:700;font-size:1.1rem;padding:10px 0 0;border-top:1px solid var(--c-border);margin-top:6px"><span>Total</span><span style="color:var(--c-accent)">$<?php echo number_format($detail['total'],2); ?></span></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><i class="bi bi-person"></i> Customer</div>
      <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <?php foreach([['Name',htmlspecialchars($detail['first_name'].' '.$detail['last_name'])],['Email',htmlspecialchars($detail['email'])],['Phone',htmlspecialchars($detail['phone']??'—')],['Payment',ucwords(str_replace('_',' ',$detail['payment_method']??'card'))]] as [$l,$v]): ?>
        <div><div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;color:var(--c-muted);margin-bottom:4px"><?php echo $l; ?></div><div style="font-weight:500"><?php echo $v; ?></div></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><i class="bi bi-geo-alt"></i> Shipping</div>
      <div class="card-body" style="font-weight:500;line-height:1.8">
        <?php echo htmlspecialchars($detail['address']); ?><br>
        <?php echo htmlspecialchars($detail['city']); ?><?php echo $detail['state']?', '.htmlspecialchars($detail['state']):''; ?> <?php echo htmlspecialchars($detail['zip']); ?><br>
        <?php echo htmlspecialchars($detail['country']); ?>
      </div>
    </div>
  </div>
  <div style="display:flex;flex-direction:column;gap:16px">
    <div class="card">
      <div class="card-header"><i class="bi bi-arrow-repeat"></i> Update Status</div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($detail['id']); ?>">
          <div class="form-group"><label class="form-label">Order Status</label>
            <select name="status" class="form-select">
              <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s): ?>
              <option value="<?php echo $s; ?>" <?php echo $detail['status']===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" name="update_status" class="btn btn-primary btn-full"><i class="bi bi-check2"></i> Save Status</button>
        </form>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><i class="bi bi-info-circle"></i> Info</div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
        <?php foreach([['Order ID',htmlspecialchars($detail['id'])],['Date',date('M j, Y — H:i',strtotime($detail['created_at']))],['Items',array_sum(array_column($detail['items'],'qty')).' items'],['Total','$'.number_format($detail['total'],2)]] as [$l,$v]): ?>
        <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:var(--c-muted)"><?php echo $l; ?></span><span style="font-weight:600"><?php echo $v; ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
    <a href="orders.php?del=<?php echo urlencode($detail['id']); ?>" class="btn btn-danger btn-full" onclick="return confirm('Delete this order?')"><i class="bi bi-trash3"></i> Delete Order</a>
  </div>
</div>

<?php else: ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px">
  <div class="admin-page-title" style="margin:0">Orders <span style="color:var(--c-muted);font-size:1rem;font-weight:400">(<?php echo $totalOrders; ?>)</span></div>
</div>
<?php if(isset($_GET['deleted'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Order deleted.</div><?php endif; ?>
<?php if(isset($_GET['updated'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Status updated for <strong><?php echo htmlspecialchars($_GET['updated']); ?></strong>.</div><?php endif; ?>
<div class="stat-cards" style="margin-bottom:24px">
  <div class="stat-card accent"><div class="num"><?php echo $totalOrders; ?></div><div class="label"><i class="bi bi-receipt"></i> Total</div></div>
  <div class="stat-card success"><div class="num">$<?php echo number_format($totalRevenue,2); ?></div><div class="label"><i class="bi bi-currency-dollar"></i> Revenue</div></div>
  <div class="stat-card warning"><div class="num"><?php echo $pendingCount; ?></div><div class="label"><i class="bi bi-clock"></i> Pending</div></div>
  <div class="stat-card blue"><div class="num"><?php echo $deliveredCount; ?></div><div class="label"><i class="bi bi-check-circle"></i> Delivered</div></div>
</div>
<form method="GET" style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap">
  <div class="search-wrap" style="flex:1;min-width:200px"><i class="bi bi-search"></i><input type="text" name="q" class="form-control" placeholder="Search ID, name or email…" value="<?php echo htmlspecialchars($filterSearch); ?>"></div>
  <select name="status" class="form-select" style="width:auto" onchange="this.form.submit()">
    <option value="">All Statuses</option>
    <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $filterStatus===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?>
  </select>
  <button type="submit" class="btn btn-primary">Filter</button>
  <?php if($filterStatus||$filterSearch): ?><a href="orders.php" class="btn btn-ghost">Clear</a><?php endif; ?>
</form>
<?php if(empty($orders)): ?>
<div class="empty-state"><div class="empty-icon"><i class="bi bi-receipt"></i></div><div class="empty-title">No orders found</div></div>
<?php else: ?>
<div class="table-wrap">
  <table>
    <thead><tr><th>Order ID</th><th>Date</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($orders as $o):
        $itemCount=db()->prepare('SELECT SUM(qty) FROM order_items WHERE order_id=:oid'); $itemCount->execute(['oid'=>$o['id']]); $qty=(int)$itemCount->fetchColumn();
      ?>
      <tr>
        <td style="font-family:monospace;font-weight:700;color:var(--c-accent);font-size:.85rem"><?php echo htmlspecialchars($o['id']); ?></td>
        <td style="font-size:.78rem;color:var(--c-muted);white-space:nowrap"><?php echo date('M j, Y',strtotime($o['created_at'])); ?><br><span style="font-size:.7rem"><?php echo date('H:i',strtotime($o['created_at'])); ?></span></td>
        <td><div style="font-weight:500;font-size:.85rem"><?php echo htmlspecialchars($o['first_name'].' '.$o['last_name']); ?></div><div style="font-size:.72rem;color:var(--c-muted)"><?php echo htmlspecialchars($o['email']); ?></div></td>
        <td style="font-size:.85rem;color:var(--c-muted)"><?php echo $qty; ?> item(s)</td>
        <td style="font-family:'Syne',sans-serif;font-weight:700;white-space:nowrap">$<?php echo number_format($o['total'],2); ?></td>
        <td style="font-size:.8rem;text-transform:capitalize;color:var(--c-muted)"><?php echo htmlspecialchars(str_replace('_',' ',$o['payment_method']??'card')); ?></td>
        <td>
          <form method="POST" style="display:inline-flex;gap:6px;align-items:center">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($o['id']); ?>">
            <select name="status" class="form-select" style="padding:5px 8px;font-size:.75rem;width:auto;border-radius:8px" onchange="this.form.submit()">
              <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $o['status']===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?>
            </select>
            <input type="hidden" name="update_status" value="1">
          </form>
        </td>
        <td style="white-space:nowrap">
          <a href="orders.php?view=<?php echo urlencode($o['id']); ?>" class="btn btn-ghost btn-sm"><i class="bi bi-eye"></i></a>
          <a href="orders.php?del=<?php echo urlencode($o['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete order <?php echo addslashes($o['id']); ?>?')"><i class="bi bi-trash3"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; endif; ?>
<?php include 'admin_footer.php'; ?>
