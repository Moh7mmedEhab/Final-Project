<?php $pageTitle = 'About Us'; include 'includes/header.php'; ?>

<div class="about-hero">
  <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,107,53,0.1);border:1px solid rgba(255,107,53,0.25);color:var(--c-accent);font-size:.75rem;font-weight:600;padding:5px 14px;border-radius:20px;margin-bottom:20px;text-transform:uppercase;letter-spacing:.5px">
    Our Story
  </div>
  <h1 style="font-family:'Syne',sans-serif;font-size:clamp(2rem,5vw,3rem);font-weight:800;letter-spacing:-1px;margin-bottom:16px">
    Built for Modern <span style="color:var(--c-accent)">Shoppers</span>
  </h1>
  <p style="color:var(--c-muted);font-size:1rem;max-width:580px;margin:0 auto;line-height:1.8">
    PrimeCart was founded with a simple mission — make premium products accessible to everyone, with a shopping experience that's fast, secure, and genuinely enjoyable.
  </p>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:60px">
  <?php
  $stats = [
    ['val'=>'50K+','label'=>'Happy Customers'],
    ['val'=>'200+','label'=>'Products'],
    ['val'=>'30+','label'=>'Countries Served'],
    ['val'=>'4.9','label'=>'Average Rating'],
  ];
  foreach ($stats as $s): ?>
  <div style="background:var(--c-surface);border:1px solid var(--c-border);border-radius:var(--radius-lg);padding:28px;text-align:center">
    <div style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:var(--c-accent);margin-bottom:4px"><?php echo $s['val']; ?></div>
    <div style="font-size:.82rem;color:var(--c-muted)"><?php echo $s['label']; ?></div>
  </div>
  <?php endforeach; ?>
</div>

<section>
  <div class="section-header">
    <h2 class="section-title">Why Choose <span>PrimeCart</span></h2>
  </div>
  <div class="features-grid">
    <?php
    $features = [
      ['icon'=>'bi-truck','title'=>'Fast Delivery','desc'=>'Get your orders delivered within 2 business days. Free shipping on orders over $50.'],
      ['icon'=>'bi-shield-check','title'=>'Secure Payments','desc'=>'All transactions are 256-bit SSL encrypted. We never store your payment details.'],
      ['icon'=>'bi-arrow-counterclockwise','title'=>'Easy Returns','desc'=>'Not satisfied? Return any item within 30 days for a full refund, no questions asked.'],
      ['icon'=>'bi-headset','title'=>'24/7 Support','desc'=>'Our dedicated team is available around the clock to help with any questions.'],
      ['icon'=>'bi-star','title'=>'Curated Quality','desc'=>'Every product is hand-picked by our team to ensure it meets our quality standards.'],
      ['icon'=>'bi-geo-alt','title'=>'Global Reach','desc'=>'We ship to over 30 countries worldwide. Wherever you are, we\'ve got you covered.'],
    ];
    foreach ($features as $f): ?>
    <div class="feature-card fade-up">
      <div class="feature-icon"><i class="bi <?php echo $f['icon']; ?>"></i></div>
      <h3><?php echo $f['title']; ?></h3>
      <p><?php echo $f['desc']; ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section style="margin-top:60px">
  <div class="section-header">
    <h2 class="section-title">Meet the <span>Team</span></h2>
  </div>
  <div class="team-grid">
    <?php
    $team = [
      ['init'=>'ME','name'=>'Mohammed Ehab','role'=>'Creator']
    ];
    foreach ($team as $m): ?>
    <div class="team-card fade-up">
      <div class="team-avatar"><?php echo $m['init']; ?></div>
      <h4><?php echo $m['name']; ?></h4>
      <p><?php echo $m['role']; ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section style="margin-top:60px">
  <div style="background:linear-gradient(135deg,rgba(255,107,53,0.1),rgba(79,156,249,0.05));border:1px solid rgba(255,107,53,0.15);border-radius:var(--radius-lg);padding:48px 40px;text-align:center">
    <h2 style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:12px">Ready to start shopping?</h2>
    <p style="color:var(--c-muted);margin-bottom:28px">Discover thousands of products at unbeatable prices.</p>
    <a href="products.php" class="btn btn-primary btn-lg"><i class="bi bi-bag"></i> Browse Products</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
