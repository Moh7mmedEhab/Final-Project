<?php
require_once __DIR__ . '/includes/data.php';
$id = (int)($_GET['id'] ?? 0);
$p  = getProductById($id);
if (!$p) { header('Location: products.php'); exit; }
$pageTitle = $p['name'];
include 'includes/header.php';
$related = getRelatedProducts($p['id'], $p['category']);
?>

<div class="breadcrumb" style="margin-bottom:24px">
  <a href="index.php">Home</a><i class="bi bi-chevron-right" style="font-size:.7rem"></i>
  <a href="products.php">Products</a><i class="bi bi-chevron-right" style="font-size:.7rem"></i>
  <a href="products.php?cat=<?php echo urlencode($p['category']); ?>"><?php echo htmlspecialchars($p['category']); ?></a>
  <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
  <span><?php echo htmlspecialchars($p['name']); ?></span>
</div>

<div class="product-detail-grid">
  <div>
    <img class="product-detail-img" src="<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='https://via.placeholder.com/600?text=Product'">
  </div>
  <div class="product-detail-meta">
    <div>
      <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:var(--c-accent);font-weight:600;margin-bottom:8px"><?php echo htmlspecialchars($p['category']); ?></div>
      <h1 style="font-family:'Syne',sans-serif;font-size:1.9rem;font-weight:800;line-height:1.2;margin-bottom:12px"><?php echo htmlspecialchars($p['name']); ?></h1>
      <div class="product-rating" style="margin-bottom:16px">
        <span class="stars" style="font-size:1rem">★★★★★</span>
        <span class="rating-val"><?php echo number_format($p['rating'],1); ?> out of 5</span>
      </div>
    </div>
    <div class="product-detail-price">$<?php echo number_format($p['price'],2); ?></div>
    <div class="<?php echo $p['stock']>5?'product-stock':'product-stock low'; ?>">
      <i class="bi <?php echo $p['stock']>5?'bi-check-circle':'bi-exclamation-triangle'; ?>"></i>
      <?php echo $p['stock']>5?'In Stock ('.$p['stock'].' available)':'Only '.$p['stock'].' left!'; ?>
    </div>
    <p style="color:var(--c-muted);line-height:1.7;font-size:.95rem"><?php echo htmlspecialchars($p['description']); ?></p>
    <!-- QTY + ADD -->
    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
      <div class="qty-control" style="border-radius:10px">
        <button class="qty-btn" onclick="const q=document.getElementById('dQty');if(+q.value>1)q.value--">−</button>
        <input type="number" id="dQty" value="1" min="1" max="<?php echo $p['stock']; ?>"
          style="width:50px;text-align:center;background:var(--c-surface);border:none;color:var(--c-text);font-weight:600;font-size:1rem;padding:0">
        <button class="qty-btn" onclick="const q=document.getElementById('dQty');q.value=Math.min(+q.value+1,<?php echo $p['stock']; ?>)">+</button>
      </div>
      <button class="btn btn-primary btn-lg" style="flex:1"
        onclick="const q=+document.getElementById('dQty').value;for(let i=0;i<q;i++)addToCart(<?php echo $p['id']; ?>,'<?php echo addslashes(htmlspecialchars($p['name'])); ?>',<?php echo $p['price']; ?>,'<?php echo addslashes($p['img']); ?>','<?php echo addslashes($p['category']); ?>')">
        <i class="bi bi-cart-plus"></i> Add to Cart
      </button>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;padding:20px;background:var(--c-surface2);border-radius:var(--radius);border:1px solid var(--c-border)">
      <div style="display:flex;gap:8px;font-size:.82rem"><span style="color:var(--c-muted);width:90px;flex-shrink:0">Category</span><span><?php echo htmlspecialchars($p['category']); ?></span></div>
      <div style="display:flex;gap:8px;font-size:.82rem"><span style="color:var(--c-muted);width:90px;flex-shrink:0">Product ID</span><span>#<?php echo $p['id']; ?></span></div>
      <div style="display:flex;gap:8px;font-size:.82rem"><span style="color:var(--c-muted);width:90px;flex-shrink:0">Shipping</span><span style="color:var(--c-success)">Free on orders $50+</span></div>
      <div style="display:flex;gap:8px;font-size:.82rem"><span style="color:var(--c-muted);width:90px;flex-shrink:0">Returns</span><span>30-day easy returns</span></div>
    </div>
    <a href="products.php" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Back to Products</a>
  </div>
</div>

<?php if (!empty($related)): ?>
<section style="margin-top:60px">
  <div class="section-header"><h2 class="section-title">Related <span>Products</span></h2></div>
  <div class="products-grid">
    <?php foreach ($related as $r): ?>
    <div class="product-card fade-up">
      <div class="product-img-wrap">
        <img src="<?php echo htmlspecialchars($r['img']); ?>" alt="<?php echo htmlspecialchars($r['name']); ?>" loading="lazy" onerror="this.src='https://via.placeholder.com/400x300'">
        <div class="product-card-overlay"><a href="product.php?id=<?php echo $r['id']; ?>" class="btn btn-secondary btn-sm"><i class="bi bi-eye"></i> View</a></div>
      </div>
      <div class="product-card-body">
        <div class="product-cat"><?php echo htmlspecialchars($r['category']); ?></div>
        <div class="product-name"><?php echo htmlspecialchars($r['name']); ?></div>
        <div class="product-desc"><?php echo htmlspecialchars($r['description']); ?></div>
      </div>
      <div class="product-footer">
        <span class="product-price">$<?php echo number_format($r['price'],2); ?></span>
        <button class="btn-add-cart" data-cart-id="<?php echo $r['id']; ?>"
          onclick="addToCart(<?php echo $r['id']; ?>,'<?php echo addslashes(htmlspecialchars($r['name'])); ?>',<?php echo $r['price']; ?>,'<?php echo addslashes($r['img']); ?>','<?php echo addslashes($r['category']); ?>')">
          <i class="bi bi-cart-plus"></i> Add
        </button>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
