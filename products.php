<?php
$pageTitle = 'Products';
include 'includes/header.php';
require_once __DIR__ . '/includes/data.php';

$cat    = trim($_GET['cat']  ?? '');
$search = trim($_GET['q']    ?? '');
$sort   = trim($_GET['sort'] ?? 'default');

$products   = getProducts($cat, $search, $sort);
$categories = getCategories();
$catMap     = array_column($categories, 'name', 'slug');
?>

<div class="page-header">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
    <span>Products<?php echo $cat ? ' / ' . htmlspecialchars($catMap[$cat] ?? $cat) : ''; ?></span>
  </div>
  <h1><?php echo $cat ? htmlspecialchars($catMap[$cat] ?? $cat) : 'All Products'; ?></h1>
  <p><?php echo count($products); ?> products<?php echo $search ? ' for "' . htmlspecialchars($search) . '"' : ''; ?></p>
</div>

<form method="GET" style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap">
  <?php if ($cat): ?><input type="hidden" name="cat" value="<?php echo htmlspecialchars($cat); ?>"><?php endif; ?>
  <div class="search-wrap" style="flex:1;min-width:200px">
    <i class="bi bi-search"></i>
    <input type="text" name="q" class="form-control" placeholder="Search products…" value="<?php echo htmlspecialchars($search); ?>">
  </div>
  <select name="sort" class="form-select" style="width:auto" onchange="this.form.submit()">
    <option value="default"    <?php echo $sort==='default'   ?'selected':''; ?>>Default</option>
    <option value="price_asc"  <?php echo $sort==='price_asc' ?'selected':''; ?>>Price: Low → High</option>
    <option value="price_desc" <?php echo $sort==='price_desc'?'selected':''; ?>>Price: High → Low</option>
    <option value="rating"     <?php echo $sort==='rating'    ?'selected':''; ?>>Top Rated</option>
  </select>
  <button type="submit" class="btn btn-primary">Search</button>
  <?php if ($search || $cat || $sort !== 'default'): ?><a href="products.php" class="btn btn-ghost">Clear</a><?php endif; ?>
</form>

<div class="cats-bar">
  <button class="cat-btn <?php echo !$cat ? 'active' : ''; ?>"
    onclick="location.href='products.php<?php echo $search ? '?q=' . urlencode($search) : ''; ?>'">All</button>
  <?php foreach ($categories as $c): ?>
  <button class="cat-btn <?php echo $cat === $c['slug'] ? 'active' : ''; ?>"
    onclick="location.href='products.php?cat=<?php echo urlencode($c['slug']); ?><?php echo $search ? '&q=' . urlencode($search) : ''; ?><?php echo $sort !== 'default' ? '&sort=' . $sort : ''; ?>'">
    <i class="bi <?php echo htmlspecialchars($c['icon']); ?>"></i> <?php echo htmlspecialchars($c['name']); ?>
  </button>
  <?php endforeach; ?>
</div>

<?php if (empty($products)): ?>
<div class="empty-state">
  <div class="empty-icon"><i class="bi bi-search"></i></div>
  <div class="empty-title">No products found</div>
  <div class="empty-subtitle">Try a different search or category</div>
  <a href="products.php" class="btn btn-primary">View All</a>
</div>
<?php else: ?>
<div class="products-grid">
  <?php foreach ($products as $p): ?>
  <div class="product-card fade-up">
    <?php if ($p['rating'] >= 4.8): ?>
      <div class="product-card-badge">Top Rated</div>
    <?php elseif ($p['stock'] <= 5): ?>
      <div class="product-card-badge" style="background:var(--c-warning);color:#000">Low Stock</div>
    <?php endif; ?>
    <div class="product-img-wrap">
      <img src="<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" loading="lazy" onerror="this.src='https://via.placeholder.com/400x300?text=Product'">
      <div class="product-card-overlay">
        <a href="product.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm"><i class="bi bi-eye"></i> View</a>
      </div>
    </div>
    <div class="product-card-body">
      <div class="product-cat"><?php echo htmlspecialchars($catMap[$p['category']] ?? $p['category']); ?></div>
      <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
      <div class="product-desc"><?php echo htmlspecialchars($p['description']); ?></div>
      <div class="product-rating">
        <span class="stars">★★★★★</span>
        <span class="rating-val"><?php echo number_format($p['rating'],1); ?></span>
        <span style="margin-left:auto;font-size:.72rem;color:var(--c-muted)"><?php echo $p['stock']; ?> left</span>
      </div>
    </div>
    <div class="product-footer">
      <span class="product-price">$<?php echo number_format($p['price'],2); ?></span>
      <button class="btn-add-cart" data-cart-id="<?php echo $p['id']; ?>"
        onclick="addToCart(<?php echo $p['id']; ?>,'<?php echo addslashes(htmlspecialchars($p['name'])); ?>',<?php echo $p['price']; ?>,'<?php echo addslashes($p['img']); ?>','<?php echo addslashes($p['category']); ?>')">
        <i class="bi bi-cart-plus"></i> Add to Cart
      </button>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
