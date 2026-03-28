<?php

$pageTitle = 'Add Product';
include 'admin_header.php';
require_once '../includes/db.php';
require_once '../includes/data.php';

$error      = '';
$categories = getCategories(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']     ?? '');
    $price  = (float) ($_POST['price']   ?? 0);
    $img    = trim($_POST['img']      ?? '');
    $desc   = trim($_POST['desc']     ?? '');
    $cat    = trim($_POST['category'] ?? '');
    $stock  = (int) ($_POST['stock']    ?? 10);
    $rating = (float) ($_POST['rating']  ?? 4.5);

    if (!$name || !$price || !$img || !$desc) {
        $error = 'Name, price, image and description are required.';
    } else {
        $st = db()->prepare(
            'INSERT INTO products (name, price, img, description, category, stock, rating)
             VALUES (:n, :p, :i, :d, :c, :s, :r)'
        );
        $st->execute([
            'n' => $name,
            'p' => $price,
            'i' => $img,
            'd' => $desc,
            'c' => $cat,
            's' => $stock,
            'r' => $rating,
        ]);
        header('Location: products.php?added=1');
        exit;
    }
}

?>

<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
    <a href="products.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="admin-page-title" style="margin:0">Add New Product</div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">

    <div class="card">
        <div class="card-header">Product Details</div>
        <div class="card-body">
            <form method="POST" novalidate>

                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="e.g. Sony WH-1000XM5"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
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
                            min="0"
                            placeholder="0.00"
                            value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock</label>
                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            min="0"
                            value="<?php echo htmlspecialchars($_POST['stock'] ?? '10'); ?>">
                    </div>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">— Select category —</option>
                            <?php foreach ($categories as $c): ?>
                                <option
                                    value="<?php echo htmlspecialchars($c['slug']); ?>"
                                    <?php echo ($_POST['category'] ?? '') === $c['slug'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['name']); ?>
                                    <?php echo !$c['active'] ? ' (hidden)' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Rating (1–5)</label>
                        <input
                            type="number"
                            name="rating"
                            class="form-control"
                            step="0.1"
                            min="1"
                            max="5"
                            value="<?php echo htmlspecialchars($_POST['rating'] ?? '4.5'); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Image URL *</label>
                    <input
                        type="url"
                        name="img"
                        id="imgInput"
                        class="form-control"
                        placeholder="https://images.unsplash.com/…"
                        value="<?php echo htmlspecialchars($_POST['img'] ?? ''); ?>"
                        oninput="const p=document.getElementById('imgPreview');p.src=this.value;p.style.display='block'"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description *</label>
                    <textarea name="desc" class="form-control" rows="4" required><?php echo htmlspecialchars($_POST['desc'] ?? ''); ?></textarea>
                </div>

                <div style="display:flex;gap:12px">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Product
                    </button>
                    <a href="products.php" class="btn btn-ghost">Cancel</a>
                </div>

            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Image Preview</div>
        <div class="card-body" style="padding:16px">
            <img
                id="imgPreview"
                src="<?php echo htmlspecialchars($_POST['img'] ?? ''); ?>"
                style="width:100%;border-radius:10px;aspect-ratio:4/3;object-fit:cover;background:var(--c-surface2);<?php echo empty($_POST['img']) ? 'display:none' : ''; ?>"
                onerror="this.style.display='none'">
        </div>
    </div>

</div>

<?php include 'admin_footer.php'; ?>
