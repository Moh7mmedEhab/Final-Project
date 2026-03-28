<?php $pageTitle = 'Shopping Cart'; include 'includes/header.php'; ?>

<div class="page-header">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
    <span>Cart</span>
  </div>
  <h1>Shopping Cart</h1>
</div>

<div id="cartEmpty" style="display:none">
  <div class="empty-state">
    <div class="empty-icon"><i class="bi bi-cart-x"></i></div>
    <div class="empty-title">Your cart is empty</div>
    <div class="empty-subtitle">Add some products and they'll appear here</div>
    <a href="products.php" class="btn btn-primary btn-lg" style="margin-top:8px"><i class="bi bi-bag"></i> Start Shopping</a>
  </div>
</div>

<div class="cart-layout" id="cartLayout" style="display:none">

  <div>

    <div style="background:var(--c-surface);border:1px solid var(--c-border);border-radius:var(--radius);padding:16px 20px;margin-bottom:16px">
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:.82rem">
        <span id="freeShippingMsg" style="color:var(--c-muted)">Add $50.00 more for free shipping</span>
        <span style="color:var(--c-accent);font-weight:600">FREE</span>
      </div>
      <div style="background:var(--c-surface2);border-radius:4px;height:6px;overflow:hidden">
        <div id="freeShippingBar" style="height:100%;background:linear-gradient(90deg,var(--c-accent),var(--c-accent2));border-radius:4px;width:0%;transition:width .5s ease"></div>
      </div>
    </div>

    <div class="cart-items-card">
      <div style="padding:16px 20px;border-bottom:1px solid var(--c-border);display:flex;justify-content:space-between;align-items:center">
        <span style="font-family:'Syne',sans-serif;font-weight:700">Cart Items</span>
        <button onclick="if(confirm('Clear entire cart?')){clearCart()}" style="font-size:.78rem;color:var(--c-muted);background:none;border:none;cursor:pointer">
          <i class="bi bi-trash3"></i> Clear All
        </button>
      </div>
      <div id="cartItems"></div>
    </div>

    <div style="margin-top:16px;display:flex;gap:12px;flex-wrap:wrap">
      <a href="products.php" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
    </div>
  </div>

  <div>
    <div class="cart-summary">
      <div class="summary-title">Order Summary</div>

      <div class="summary-row">
        <span>Subtotal</span>
        <span class="val" id="summarySubtotal">$0.00</span>
      </div>
      <div class="summary-row" id="discountRow" style="display:none;color:var(--c-success)">
        <span>Discount</span>
        <span class="val discount" id="summaryDiscount" style="color:var(--c-success)">-$0.00</span>
      </div>
      <div class="summary-row">
        <span>Shipping</span>
        <span class="val" id="summaryShipping">—</span>
      </div>
      <div class="summary-row total">
        <span>Total</span>
        <span class="val" id="summaryTotal">$0.00</span>
      </div>

      <div id="couponRow" style="margin-top:16px">
        <form id="couponForm">
          <div style="font-size:.78rem;color:var(--c-muted);margin-bottom:8px;font-weight:500">Have a coupon?</div>
          <div class="input-group">
            <input type="text" id="couponInput" class="form-control" placeholder="Enter coupon code" style="text-transform:uppercase">
            <button type="submit" class="btn btn-primary">Apply</button>
          </div>
        </form>
      </div>
      <div class="coupon-applied" id="couponDisplay" style="display:none"></div>

      <a href="checkout.php" class="btn btn-primary btn-full btn-lg" style="margin-top:20px">
        <i class="bi bi-lock"></i> Secure Checkout
      </a>
      <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-top:12px;font-size:.75rem;color:var(--c-muted)">
        <i class="bi bi-shield-check" style="color:var(--c-success)"></i>
        256-bit SSL encrypted checkout
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
