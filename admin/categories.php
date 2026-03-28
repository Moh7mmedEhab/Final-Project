<?php
$pageTitle = 'Categories';
include 'admin_header.php';
require_once '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $name  = trim($_POST['name']  ?? '');
        $slug  = trim($_POST['slug']  ?? '');
        $icon  = trim($_POST['icon']  ?? 'bi-tag');
        $order = (int)($_POST['sort_order'] ?? 0);
        if (!$name || !$slug) {
            $error = 'Name and slug are required.';
        } elseif (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
            $error = 'Slug must be lowercase letters, numbers and hyphens only.';
        } else {
            try {
                $st = db()->prepare('INSERT INTO categories (slug,name,icon,sort_order,active) VALUES (:s,:n,:i,:o,1)');
                $st->execute(['s'=>$slug,'n'=>$name,'i'=>$icon,'o'=>$order]);
                header('Location: categories.php?added=1'); exit;
            } catch (PDOException $e) {
                $error = 'Slug already exists. Choose a different slug.';
            }
        }
    }

    if (isset($_POST['edit_category'])) {
        $id    = (int)($_POST['id']    ?? 0);
        $name  = trim($_POST['name']   ?? '');
        $slug  = trim($_POST['slug']   ?? '');
        $icon  = trim($_POST['icon']   ?? 'bi-tag');
        $order = (int)($_POST['sort_order'] ?? 0);
        $active= isset($_POST['active']) ? 1 : 0;
        if (!$name || !$slug) {
            $error = 'Name and slug are required.';
        } elseif (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
            $error = 'Slug must be lowercase letters, numbers and hyphens only.';
        } else {
            try {
                $st = db()->prepare('UPDATE categories SET slug=:s,name=:n,icon=:i,sort_order=:o,active=:a WHERE id=:id');
                $st->execute(['s'=>$slug,'n'=>$name,'i'=>$icon,'o'=>$order,'a'=>$active,'id'=>$id]);
                header('Location: categories.php?updated=1'); exit;
            } catch (PDOException $e) {
                $error = 'Slug already used by another category.';
            }
        }
    }
}

if (isset($_GET['del']) && (int)$_GET['del']) {
    $id = (int)$_GET['del'];
    $st = db()->prepare('SELECT COUNT(*) FROM products WHERE category=(SELECT slug FROM categories WHERE id=:id)');
    $st->execute(['id'=>$id]);
    $inUse = (int)$st->fetchColumn();
    if ($inUse > 0) {
        $error = "Cannot delete: $inUse product(s) use this category. Reassign them first.";
    } else {
        $st = db()->prepare('DELETE FROM categories WHERE id=:id');
        $st->execute(['id'=>$id]);
        header('Location: categories.php?deleted=1'); exit;
    }
}

if (isset($_GET['toggle']) && (int)$_GET['toggle']) {
    $st = db()->prepare('UPDATE categories SET active=1-active WHERE id=:id');
    $st->execute(['id'=>(int)$_GET['toggle']]);
    header('Location: categories.php'); exit;
}

$editId = (int)($_GET['edit'] ?? 0);
$editCat = null;
if ($editId) {
    $st = db()->prepare('SELECT * FROM categories WHERE id=:id LIMIT 1');
    $st->execute(['id'=>$editId]);
    $editCat = $st->fetch();
}

$categories = db()->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category=c.slug) as product_count FROM categories c ORDER BY c.sort_order, c.name')->fetchAll();

$ICONS = [
    'bi-tag','bi-cpu','bi-bag','bi-house-heart','bi-watch','bi-phone','bi-laptop',
    'bi-headphones','bi-camera','bi-bicycle','bi-book','bi-brush','bi-cart','bi-gem',
    'bi-music-note','bi-palette','bi-scissors','bi-shoe','bi-sunglasses','bi-tools',
];
?>

<div class="admin-page-title">Categories</div>

<?php if ($error): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<?php if (isset($_GET['added'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Category added.</div><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Category updated.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Category deleted.</div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start">

    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
            <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:1rem">All Categories (<?php echo count($categories); ?>)</h3>
            <?php if ($editCat): ?>
            <a href="categories.php" class="btn btn-ghost btn-sm"><i class="bi bi-x"></i> Cancel Edit</a>
            <?php endif; ?>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--c-muted);padding:40px">No categories yet. Add one →</td></tr>
                    <?php else: foreach ($categories as $cat): ?>
                    <tr style="<?php echo $editCat && $editCat['id']==$cat['id'] ? 'background:rgba(255,107,53,0.05);' : ''; ?>">
                        <td style="color:var(--c-muted);font-size:.85rem;text-align:center"><?php echo $cat['sort_order']; ?></td>
                        <td style="text-align:center;font-size:1.2rem"><i class="bi <?php echo htmlspecialchars($cat['icon']); ?>"></i></td>
                        <td style="font-weight:600"><?php echo htmlspecialchars($cat['name']); ?></td>
                        <td><code style="background:var(--c-surface2);padding:2px 8px;border-radius:5px;font-size:.8rem;color:var(--c-accent)"><?php echo htmlspecialchars($cat['slug']); ?></code></td>
                        <td style="text-align:center">
                            <a href="../products.php?cat=<?php echo urlencode($cat['slug']); ?>" target="_blank" style="color:var(--c-blue);text-decoration:none;font-size:.85rem">
                                <?php echo $cat['product_count']; ?> <i class="bi bi-arrow-up-right-square" style="font-size:.7rem"></i>
                            </a>
                        </td>
                        <td>
                            <a href="categories.php?toggle=<?php echo $cat['id']; ?>" style="text-decoration:none">
                                <span class="badge <?php echo $cat['active'] ? 'badge-success' : 'badge-danger'; ?>">
                                    <?php echo $cat['active'] ? 'Active' : 'Hidden'; ?>
                                </span>
                            </a>
                        </td>
                        <td style="white-space:nowrap">
                            <a href="categories.php?edit=<?php echo $cat['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                            <?php if ($cat['product_count'] == 0): ?>
                            <a href="categories.php?del=<?php echo $cat['id']; ?>" class="btn btn-danger btn-sm" title="Delete"
                               onclick="return confirm('Delete category \'<?php echo addslashes(htmlspecialchars($cat['name'])); ?>\'?')">
                                <i class="bi bi-trash3"></i>
                            </a>
                            <?php else: ?>
                            <button class="btn btn-ghost btn-sm" title="Has products — reassign first" disabled style="opacity:.4"><i class="bi bi-trash3"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px;font-size:.78rem;color:var(--c-muted)">
            <i class="bi bi-info-circle"></i> Click the status badge to toggle visibility. Categories with products cannot be deleted — reassign products first.
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <?php if ($editCat): ?>
            <i class="bi bi-pencil"></i> Edit Category
            <?php else: ?>
            <i class="bi bi-plus-circle"></i> Add Category
            <?php endif; ?>
        </div>
        <div class="card-body">
            <form method="POST" novalidate>
                <?php if ($editCat): ?>
                <input type="hidden" name="id" value="<?php echo $editCat['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" class="form-control"
                        placeholder="e.g. Electronics"
                        value="<?php echo htmlspecialchars($editCat ? ($_POST['name'] ?? $editCat['name']) : ($_POST['name'] ?? '')); ?>"
                        oninput="if(!this.form.elements['slug'].dataset.manual){this.form.elements['slug'].value=this.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')}"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label">Slug * <span style="color:var(--c-muted);font-weight:400">(URL-friendly)</span></label>
                    <input type="text" name="slug" class="form-control"
                        placeholder="e.g. electronics"
                        value="<?php echo htmlspecialchars($editCat ? ($_POST['slug'] ?? $editCat['slug']) : ($_POST['slug'] ?? '')); ?>"
                        oninput="this.dataset.manual='1';this.value=this.value.toLowerCase().replace(/[^a-z0-9\-]/g,'')"
                        style="font-family:monospace"
                        required>
                    <div style="font-size:.72rem;color:var(--c-muted);margin-top:4px">Used in URLs: /products.php?cat=<strong>slug</strong></div>
                </div>

                <div class="form-group">
                    <label class="form-label">Icon <span style="color:var(--c-muted);font-weight:400">(Bootstrap Icons)</span></label>
                    <div style="display:flex;gap:8px;align-items:center">
                        <input type="text" name="icon" id="iconInput" class="form-control"
                            placeholder="bi-tag"
                            value="<?php echo htmlspecialchars($editCat ? ($_POST['icon'] ?? $editCat['icon']) : ($_POST['icon'] ?? 'bi-tag')); ?>"
                            oninput="document.getElementById('iconPreview').className='bi '+this.value">
                        <div id="iconPreview" class="bi <?php echo htmlspecialchars($editCat ? ($editCat['icon']) : 'bi-tag'); ?>"
                            style="font-size:1.6rem;width:40px;flex-shrink:0;text-align:center;color:var(--c-accent)"></div>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:10px">
                        <?php foreach ($ICONS as $ic): ?>
                        <button type="button"
                            onclick="document.getElementById('iconInput').value='<?php echo $ic; ?>';document.getElementById('iconPreview').className='bi <?php echo $ic; ?>'"
                            title="<?php echo $ic; ?>"
                            style="width:34px;height:34px;border:1px solid var(--c-border);background:var(--c-surface2);border-radius:7px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--c-muted);font-size:.9rem;transition:all .15s"
                            onmouseover="this.style.borderColor='var(--c-accent)';this.style.color='var(--c-accent)'"
                            onmouseout="this.style.borderColor='var(--c-border)';this.style.color='var(--c-muted)'">
                            <i class="bi <?php echo $ic; ?>"></i>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" min="0"
                            value="<?php echo htmlspecialchars($editCat ? ($_POST['sort_order'] ?? $editCat['sort_order']) : ($_POST['sort_order'] ?? count($categories))); ?>">
                        <div style="font-size:.72rem;color:var(--c-muted);margin-top:4px">Lower = appears first</div>
                    </div>
                    <?php if ($editCat): ?>
                    <div class="form-group">
                        <label class="form-label">Visibility</label>
                        <label style="display:flex;align-items:center;gap:10px;padding:11px 16px;background:var(--c-surface2);border:1px solid var(--c-border);border-radius:10px;cursor:pointer;margin:0">
                            <input type="checkbox" name="active" value="1" <?php echo ($editCat['active'] ?? 1) ? 'checked' : ''; ?> style="width:16px;height:16px;accent-color:var(--c-accent)">
                            <span style="font-size:.875rem">Visible in shop</span>
                        </label>
                    </div>
                    <?php endif; ?>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <?php if ($editCat): ?>
                    <button type="submit" name="edit_category" class="btn btn-warning" style="flex:1">
                        <i class="bi bi-check2"></i> Save Changes
                    </button>
                    <a href="categories.php" class="btn btn-ghost">Cancel</a>
                    <?php else: ?>
                    <button type="submit" name="add_category" class="btn btn-primary btn-full">
                        <i class="bi bi-plus-circle"></i> Add Category
                    </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

</div>

<?php include 'admin_footer.php'; ?>
