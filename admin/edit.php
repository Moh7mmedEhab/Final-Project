<?php

$pageTitle = 'Edit Product';
include 'admin_header.php';
require_once '../includes/db.php';
require_once '../includes/data.php';

$id = (int) ($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$st->execute(['id' => $id]);
$p = $st->fetch();

if (!$p) {
    header('Location: products.php');
    exit;
}

$categories = getCategories(false);
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']     ?? '');
    $price  = (float) ($_POST['price']   ?? 0);
    $img    = trim($_POST['img']      ?? '');
    $desc   = trim($_POST['desc']     ?? '');
    $cat    = trim($_POST['category'] ?? '');
    $stock  = (int) ($_POST['stock']    ?? 10);
    $rating = (float) ($_POST['rating']  ?? 4.5);

    if (!$name || !$price || !$img || !$desc) {
        $error = 'Required fields missing.';
    } else {
        $st = db()->prepare(
            'UPDATE products
             SET name = :n, price = :p, img = :i, description = :d,
                 category = :c, stock = :s, rating = :r
             WHERE id = :id'
        );
        $st->execute([
            'n'  => $name,
            'p'  => $price,
            'i'  => $img,
            'd'  => $desc,
            'c'  => $cat,
            's'  => $stock,
            'r'  => $rating,
            'id' => $id,
        ]);
        header('Location: products.php?updated=1');
        exit;
    }
}

?>

<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
    <a href="products.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="admin-page-title" style="margin:0">
        Edit Product
        <span style="color:var(--c-muted);font-size:1rem;font-weight:400">#<?php echo $p['id']; ?></span>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">

    <div class="card">
        <div class="card-header">Edit Details</div>
        <div class="card-body">
            <form method="POST" novalidate>

                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? $p['name']); ?>"
                        required>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Price (USD) *</label>
                        <input
                            type="number"
                            name="price"
                            class="form-control"
                            step="0.01"
                            value="<?php echo htmlspecialchars($_POST['price'] ?? $p['price']); ?>"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock</label>
                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            value="<?php echo htmlspecialchars($_POST['stock'] ?? $p['stock']); ?>">
                    </div>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">— No category —</option>
                            <?php foreach ($categories as $c): ?>
                                <option
                                    value="<?php echo htmlspecialchars($c['slug']); ?>"
                                    <?php echo (($_POST['category'] ?? $p['category']) === $c['slug']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['name']); ?>
                                    <?php echo !$c['active'] ? ' (hidden)' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Rating</label>
                        <input
                            type="number"
                            name="rating"
                            class="form-control"
                            step="0.1"
                            min="1"
                            max="5"
                            value="<?php echo htmlspecialchars($_POST['rating'] ?? $p['rating']); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Image URL *</label>
                    <input
                        type="url"
                        name="img"
                        id="imgInput"
                        class="form-control"
                        value="<?php echo htmlspecialchars($_POST['img'] ?? $p['img']); ?>"
                        oninput="document.getElementById('imgPreview').src=this.value"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description *</label>
                    <textarea name="desc" class="form-control" rows="4" required><?php echo htmlspecialchars($_POST['desc'] ?? $p['description']); ?></textarea>
                </div>

                <div style="display:flex;gap:12px;flex-wrap:wrap">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check2"></i> Save Changes
                    </button>
                    <a href="products.php" class="btn btn-ghost">Cancel</a>
                    <a href="delete.php?id=<?php echo $p['id']; ?>"
                        class="btn btn-danger"
                        style="margin-left:auto"
                        onclick="return confirm('Delete this product?')">
                        <i class="bi bi-trash3"></i> Delete
                    </a>
                </div>

            </form>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header">Preview</div>
            <div class="card-body" style="padding:16px">
                <img
                    id="imgPreview"
                    src="<?php echo htmlspecialchars($p['img']); ?>"
                    style="width:100%;border-radius:10px;aspect-ratio:4/3;object-fit:cover;background:var(--c-surface2)"
                    onerror="this.src='https://via.placeholder.com/300x225'">
            </div>
        </div>
        <div class="card" style="margin-top:16px">
            <div class="card-body" style="padding:14px">
                <a href="../product.php?id=<?php echo $p['id']; ?>"
                    target="_blank"
                    class="btn btn-ghost btn-full btn-sm">
                    <i class="bi bi-box-arrow-up-right"></i> Preview on Site
                </a>
            </div>
        </div>
    </div>

</div>

<?php include 'admin_footer.php'; ?>
