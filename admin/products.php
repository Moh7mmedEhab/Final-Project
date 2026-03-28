<?php

$pageTitle = 'Products';
include 'admin_header.php';
require_once '../includes/db.php';

$search = trim($_GET['q'] ?? '');

if ($search) {
    $st = db()->prepare(
        'SELECT * FROM products WHERE name LIKE :q OR description LIKE :q ORDER BY id'
    );
    $st->execute(['q' => "%{$search}%"]);
} else {
    $st = db()->query('SELECT * FROM products ORDER BY id');
}

$products = $st->fetchAll();

?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px">
    <div class="admin-page-title" style="margin:0">
        Products
        <span style="color:var(--c-muted);font-size:1rem;font-weight:400">(<?php echo count($products); ?>)</span>
    </div>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Product
    </a>
</div>

<form method="GET" style="margin-bottom:20px">
    <div class="search-wrap" style="max-width:400px">
        <i class="bi bi-search"></i>
        <input
            type="text"
            name="q"
            class="form-control"
            placeholder="Search products…"
            value="<?php echo htmlspecialchars($search); ?>">
    </div>
</form>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Product deleted.</div>
<?php endif; ?>

<?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Product updated.</div>
<?php endif; ?>

<?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Product added.</div>
<?php endif; ?>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Rating</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" style="text-align:center;color:var(--c-muted);padding:40px">
                        No products found
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td style="color:var(--c-muted);font-size:.78rem">#<?php echo $p['id']; ?></td>
                        <td>
                            <img
                                src="<?php echo htmlspecialchars($p['img']); ?>"
                                class="img-sm"
                                onerror="this.src='https://via.placeholder.com/48'">
                        </td>
                        <td>
                            <div style="font-weight:500"><?php echo htmlspecialchars($p['name']); ?></div>
                            <div style="font-size:.72rem;color:var(--c-muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                <?php echo htmlspecialchars($p['description']); ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-info">
                                <?php echo htmlspecialchars($p['category'] ?? '—'); ?>
                            </span>
                        </td>
                        <td style="font-weight:600;white-space:nowrap">
                            $<?php echo number_format($p['price'], 2); ?>
                        </td>
                        <td>
                            <span class="badge <?php
                                echo $p['stock'] <= 5
                                    ? 'badge-danger'
                                    : ($p['stock'] <= 10 ? 'badge-warning' : 'badge-success');
                            ?>">
                                <?php echo $p['stock']; ?>
                            </span>
                        </td>
                        <td><?php echo isset($p['rating']) ? '⭐ ' . $p['rating'] : '—'; ?></td>
                        <td style="white-space:nowrap">
                            <a href="../product.php?id=<?php echo $p['id']; ?>"
                                class="btn btn-ghost btn-sm"
                                target="_blank"
                                title="Preview">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="delete.php?id=<?php echo $p['id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this product?')">
                                <i class="bi bi-trash3"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>
