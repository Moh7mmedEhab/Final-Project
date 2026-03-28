<?php

$pageTitle = 'Coupons';
include 'admin_header.php';
require_once '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_coupon'])) {
    $code     = strtoupper(trim($_POST['code']     ?? ''));
    $discount = (float) ($_POST['discount'] ?? 0);
    $type     = in_array($_POST['type'] ?? '', ['percent', 'fixed']) ? $_POST['type'] : 'percent';

    if (!$code || !$discount) {
        $error = 'Code and discount are required.';
    } else {
        try {
            $st = db()->prepare(
                'INSERT INTO coupons (code, discount, type, active) VALUES (:c, :d, :t, 1)'
            );
            $st->execute(['c' => $code, 'd' => $discount, 't' => $type]);
            header('Location: coupons.php?added=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Coupon code already exists.';
        }
    }
}

if (isset($_GET['toggle'])) {
    $code = urldecode($_GET['toggle']);
    $st   = db()->prepare('UPDATE coupons SET active = 1 - active WHERE code = :c');
    $st->execute(['c' => $code]);
    header('Location: coupons.php');
    exit;
}

if (isset($_GET['del'])) {
    $st = db()->prepare('DELETE FROM coupons WHERE code = :c');
    $st->execute(['c' => urldecode($_GET['del'])]);
    header('Location: coupons.php?deleted=1');
    exit;
}

$coupons = db()->query('SELECT * FROM coupons ORDER BY id DESC')->fetchAll();

?>

<div class="admin-page-title">Coupons</div>

<?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Coupon added.</div>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Coupon deleted.</div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($coupons)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--c-muted);padding:40px">
                            No coupons yet
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($coupons as $c): ?>
                        <tr>
                            <td style="font-family:monospace;font-weight:700;font-size:1rem;color:var(--c-accent)">
                                <?php echo htmlspecialchars($c['code']); ?>
                            </td>
                            <td style="font-weight:600">
                                <?php echo $c['discount']; ?>
                                <?php echo $c['type'] === 'percent' ? '%' : ' USD'; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $c['type'] === 'percent' ? 'badge-info' : 'badge-warning'; ?>">
                                    <?php echo $c['type']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $c['active'] ? 'badge-success' : 'badge-danger'; ?>">
                                    <?php echo $c['active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td style="white-space:nowrap">
                                <a href="coupons.php?toggle=<?php echo urlencode($c['code']); ?>"
                                    class="btn btn-ghost btn-sm"
                                    title="Toggle">
                                    <i class="bi bi-toggle-<?php echo $c['active'] ? 'on' : 'off'; ?>"></i>
                                </a>
                                <a href="coupons.php?del=<?php echo urlencode($c['code']); ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete coupon <?php echo addslashes(htmlspecialchars($c['code'])); ?>?')">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="bi bi-plus-circle"></i> Add New Coupon
        </div>
        <div class="card-body">
            <form method="POST" novalidate>

                <div class="form-group">
                    <label class="form-label">Coupon Code *</label>
                    <input
                        type="text"
                        name="code"
                        class="form-control"
                        placeholder="e.g. SUMMER25"
                        style="text-transform:uppercase;font-family:monospace"
                        required>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Discount Value *</label>
                        <input
                            type="number"
                            name="discount"
                            class="form-control"
                            step="0.01"
                            min="1"
                            placeholder="10"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="percent">Percent (%)</option>
                            <option value="fixed">Fixed ($)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="add_coupon" class="btn btn-primary btn-full">
                    <i class="bi bi-plus-circle"></i> Create Coupon
                </button>

            </form>
        </div>
    </div>

</div>

<?php include 'admin_footer.php'; ?>
