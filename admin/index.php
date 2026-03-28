<?php
$pageTitle = 'Dashboard';
include 'admin_header.php';
require_once '../includes/db.php';

$pdo = db();
$productCount  = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$userCount     = $pdo->query('SELECT COUNT(*) FROM users WHERE role="user"')->fetchColumn();
$couponCount   = $pdo->query('SELECT COUNT(*) FROM coupons WHERE active=1')->fetchColumn();
$totalRevenue  = $pdo->query('SELECT COALESCE(SUM(total),0) FROM orders')->fetchColumn();
$pendingCount  = $pdo->query('SELECT COUNT(*) FROM orders WHERE status="pending"')->fetchColumn();
$lowStockCount = $pdo->query('SELECT COUNT(*) FROM products WHERE stock<=5')->fetchColumn();

$recentOrders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentProds  = $pdo->query('SELECT * FROM products ORDER BY id DESC LIMIT 6')->fetchAll();

$SC = ['pending'=>'badge-warning','processing'=>'badge-info','shipped'=>'badge-info','delivered'=>'badge-success','cancelled'=>'badge-danger'];
?>

<div class="admin-page-title">Dashboard</div>

<div class="stat-cards">
  <div class="stat-card accent"><div class="num"><?php echo $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(); ?></div><div class="label"><i class="bi bi-receipt"></i> Total Orders</div></div>
  <div class="stat-card success"><div class="num">$<?php echo number_format($totalRevenue,2); ?></div><div class="label"><i class="bi bi-currency-dollar"></i> Revenue</div></div>
  <div class="stat-card blue"><div class="num"><?php echo $productCount; ?></div><div class="label"><i class="bi bi-box-seam"></i> Products</div></div>
  <div class="stat-card warning"><div class="num"><?php echo $pendingCount; ?></div><div class="label"><i class="bi bi-clock"></i> Pending Orders</div></div>
</div>

<!-- RECENT ORDERS -->
<div style="margin-bottom:28px">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
    <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:1rem">Recent Orders</h3>
    <a href="orders.php" class="btn btn-ghost btn-sm">View All</a>
  </div>
  <?php if (empty($recentOrders)): ?>
  <div style="background:var(--c-surface);border:1px solid var(--c-border);border-radius:var(--radius);padding:32px;text-align:center;color:var(--c-muted);font-size:.85rem">
    <i class="bi bi-receipt" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4"></i>No orders yet.
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td style="font-family:monospace;font-weight:700;color:var(--c-accent);font-size:.82rem"><?php echo htmlspecialchars($o['id']); ?></td>
          <td><div style="font-weight:500;font-size:.85rem"><?php echo htmlspecialchars($o['first_name'].' '.$o['last_name']); ?></div><div style="font-size:.72rem;color:var(--c-muted)"><?php echo htmlspecialchars($o['email']); ?></div></td>
          <td style="font-size:.78rem;color:var(--c-muted)"><?php echo date('M j, Y',strtotime($o['created_at'])); ?></td>
          <td style="font-weight:700">$<?php echo number_format($o['total'],2); ?></td>
          <td><span class="badge <?php echo $SC[$o['status']]??'badge-info'; ?>"><?php echo ucfirst($o['status']); ?></span></td>
          <td><a href="orders.php?view=<?php echo urlencode($o['id']); ?>" class="btn btn-ghost btn-sm"><i class="bi bi-eye"></i></a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- RECENT PRODUCTS -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:28px">
  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
      <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:1rem">Products</h3>
      <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Add</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Product</th><th>Price</th><th>Stock</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recentProds as $p): ?>
          <tr>
            <td style="display:flex;align-items:center;gap:10px">
              <img src="<?php echo htmlspecialchars($p['img']); ?>" class="img-sm" onerror="this.src='https://via.placeholder.com/52'">
              <span style="font-weight:500;font-size:.82rem"><?php echo htmlspecialchars($p['name']); ?></span>
            </td>
            <td style="font-weight:600;white-space:nowrap">$<?php echo number_format($p['price'],2); ?></td>
            <td><span class="badge <?php echo $p['stock']<=5?'badge-danger':($p['stock']<=10?'badge-warning':'badge-success'); ?>"><?php echo $p['stock']; ?></span></td>
            <td><a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div style="display:flex;flex-direction:column;gap:16px">
    <div class="card">
      <div class="card-header">Quick Stats</div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
        <?php foreach ([['Users',$userCount,'bi-people'],['Active Coupons',$couponCount,'bi-ticket'],['Low Stock',$lowStockCount,'bi-exclamation-triangle']] as [$l,$v,$i]): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:.875rem">
          <span style="color:var(--c-muted)"><i class="bi <?php echo $i; ?>" style="margin-right:6px"></i><?php echo $l; ?></span>
          <span style="font-weight:700"><?php echo $v; ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card">
      <div class="card-header">Quick Actions</div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
        <a href="add.php" class="btn btn-primary btn-sm btn-full"><i class="bi bi-plus-circle"></i> Add Product</a>
        <a href="orders.php" class="btn btn-secondary btn-sm btn-full"><i class="bi bi-receipt"></i> View Orders</a>
        <a href="coupons.php" class="btn btn-secondary btn-sm btn-full"><i class="bi bi-ticket-perforated"></i> Coupons</a>
        <a href="users.php" class="btn btn-ghost btn-sm btn-full"><i class="bi bi-people"></i> Users</a>
      </div>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
