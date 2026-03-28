<?php
$pageTitle = 'Home';
include 'includes/header.php';
require_once __DIR__ . '/includes/data.php';
$products   = getProducts();
$featured   = array_slice($products, 0, 8);
$categories = getCategories();
$st = db()->query('SELECT category, COUNT(*) as cnt FROM products GROUP BY category');
$catCounts  = array_column($st->fetchAll(), 'cnt', 'category');
?>

<section class="hero-section">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-badge"><i class="bi bi-lightning-charge-fill"></i> New arrivals weekly</div>
    <h1 class="hero-title">Shop Smarter,<br>Live <span class="accent">Better.</span></h1>
    <p class="hero-subtitle">Discover premium products curated for modern living. Electronics, fashion, home & more — all in one place.</p>
    <div class="hero-actions">
      <a href="products.php" class="btn btn-primary btn-lg"><i class="bi bi-bag"></i> Shop Now</a>
      <a href="about.php" class="btn btn-ghost btn-lg">Learn More</a>
    </div>
  </div>
  <div class="hero-visual">
    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800" alt="Shopping">
  </div>
</section>

<div class="stats-strip">
  <div class="stat-item"><div class="stat-icon"><i class="bi bi-truck"></i></div><div class="stat-text"><h4>Free Shipping</h4><p>On orders over $50</p></div></div>
  <div class="stat-item"><div class="stat-icon"><i class="bi bi-shield-check"></i></div><div class="stat-text"><h4>Secure Payment</h4><p>100% protected</p></div></div>
  <div class="stat-item"><div class="stat-icon"><i class="bi bi-arrow-counterclockwise"></i></div><div class="stat-text"><h4>Easy Returns</h4><p>30-day policy</p></div></div>
  <div class="stat-item"><div class="stat-icon"><i class="bi bi-headset"></i></div><div class="stat-text"><h4>24/7 Support</h4><p>Always here for you</p></div></div>
</div>

<section>
  <div class="section-header">
    <h2 class="section-title">Featured <span>Products</span></h2>
    <a href="products.php" class="btn btn-ghost btn-sm">View All <i class="bi bi-arrow-right"></i></a>
  </div>
  <div class="products-grid">
    <?php foreach ($featured as $p): ?>
    <div class="product-card fade-up">
      <?php if ($p['rating'] >= 4.8): ?><div class="product-card-badge">⭐ Top Rated</div><?php endif; ?>
      <div class="product-img-wrap">
        <img src="<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" loading="lazy" onerror="this.src='https://via.placeholder.com/400x300?text=Product'">
        <div class="product-card-overlay">
          <a href="product.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm"><i class="bi bi-eye"></i> Quick View</a>
        </div>
      </div>
      <div class="product-card-body">
        <div class="product-cat"><?php echo htmlspecialchars($p['category']); ?></div>
        <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
        <div class="product-desc"><?php echo htmlspecialchars($p['description']); ?></div>
        <div class="product-rating"><span class="stars">★★★★★</span><span class="rating-val"><?php echo number_format($p['rating'],1); ?></span></div>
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
</section>

<section style="margin-top:60px">
  <div style="background:linear-gradient(135deg,rgba(255,107,53,0.12),rgba(255,107,53,0.04));border:1px solid rgba(255,107,53,0.2);border-radius:var(--radius-lg);padding:48px 40px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:24px">
    <div>
      <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:var(--c-accent);font-weight:600;margin-bottom:8px">Limited Time</div>
      <h2 style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:8px">Free shipping on orders over <span style="color:var(--c-accent)">$50</span></h2>
      <p style="color:var(--c-muted);font-size:.9rem">Create an account for exclusive member discounts and early access to sales.</p>
    </div>
    <a href="products.php" class="btn btn-primary btn-lg"><i class="bi bi-bag"></i> Shop Now</a>
  </div>
</section>

<section style="margin-top:60px">
  <div class="section-header"><h2 class="section-title">Shop by <span>Category</span></h2></div>
  <?php if (empty($categories)): ?>
  <p style="color:var(--c-muted)">No categories yet.</p>
  <?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px">
    <?php foreach ($categories as $cat): ?>
    <a href="products.php?cat=<?php echo urlencode($cat['slug']); ?>"
      style="display:flex;flex-direction:column;align-items:center;padding:28px 16px;background:var(--c-surface);border:1px solid var(--c-border);border-radius:var(--radius-lg);text-decoration:none;transition:all .3s;text-align:center"
      onmouseover="this.style.borderColor='rgba(255,107,53,0.3)';this.style.transform='translateY(-4px)'"
      onmouseout="this.style.borderColor='var(--c-border)';this.style.transform='none'">
      <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,107,53,0.1);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--c-accent);margin-bottom:12px">
        <i class="bi <?php echo htmlspecialchars($cat['icon']); ?>"></i>
      </div>
      <span style="font-family:'Syne',sans-serif;font-weight:600;font-size:.9rem;color:var(--c-text)"><?php echo htmlspecialchars($cat['name']); ?></span>
      <span style="font-size:.75rem;color:var(--c-muted);margin-top:4px"><?php echo $catCounts[$cat['slug']] ?? 0; ?> items</span>
    </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
