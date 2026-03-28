<?php $pageTitle = 'Checkout'; include 'includes/header.php'; ?>

<div class="page-header">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
    <a href="cart.php">Cart</a>
    <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
    <span>Checkout</span>
  </div>
  <h1>Checkout</h1>
</div>

<!-- ORDER SUCCESS (hidden until submit) -->
<div id="orderSuccess" style="display:none">
  <div class="order-success">
    <div class="success-circle"><i class="bi bi-check-lg"></i></div>
    <h2 style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:8px">Order Placed!</h2>
    <p style="color:var(--c-muted);margin-bottom:8px">Thank you for your purchase. Your order is confirmed.</p>
    <p style="color:var(--c-muted);font-size:.875rem;margin-bottom:32px">Order ID: <strong id="orderId" style="color:var(--c-accent)"></strong></p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a href="index.php" class="btn btn-primary btn-lg"><i class="bi bi-house"></i> Back to Home</a>
      <a href="products.php" class="btn btn-ghost btn-lg"><i class="bi bi-bag"></i> Continue Shopping</a>
    </div>
  </div>
</div>

<!-- CHECKOUT FORM -->
<div id="checkoutFormWrap">
  <div class="checkout-grid">

    <!-- LEFT: FORM -->
    <div>
      <form id="checkoutForm" novalidate>

        <!-- Contact -->
        <div class="checkout-section-title"><i class="bi bi-person"></i> Contact Information</div>
        <div class="row-2">
          <div class="form-group">
            <label class="form-label">First Name *</label>
            <input type="text" name="first_name" class="form-control" placeholder="John" required>
          </div>
          <div class="form-group">
            <label class="form-label">Last Name *</label>
            <input type="text" name="last_name" class="form-control" placeholder="Doe" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address *</label>
          <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Phone Number</label>
          <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
        </div>

        <!-- Shipping -->
        <div class="checkout-section-title" style="margin-top:28px"><i class="bi bi-geo-alt"></i> Shipping Address</div>
        <div class="form-group">
          <label class="form-label">Street Address *</label>
          <input type="text" name="address" class="form-control" placeholder="123 Main Street, Apt 4B" required>
        </div>
        <div class="row-2">
          <div class="form-group">
            <label class="form-label">City *</label>
            <input type="text" name="city" class="form-control" placeholder="New York" required>
          </div>
          <div class="form-group">
            <label class="form-label">ZIP / Postal Code *</label>
            <input type="text" name="zip" class="form-control" placeholder="10001" required>
          </div>
        </div>
        <div class="row-2">
          <div class="form-group">
            <label class="form-label">State / Province</label>
            <input type="text" name="state" class="form-control" placeholder="NY">
          </div>
          <div class="form-group">
            <label class="form-label">Country *</label>
            <select name="country" class="form-select" required>
              <option value="US">United States</option>
              <option value="EG">Egypt</option>
              <option value="GB">United Kingdom</option>
              <option value="CA">Canada</option>
              <option value="AU">Australia</option>
              <option value="DE">Germany</option>
              <option value="FR">France</option>
            </select>
          </div>
        </div>

        <!-- Payment -->
        <div class="checkout-section-title" style="margin-top:28px"><i class="bi bi-credit-card"></i> Payment Method</div>
        <div class="payment-methods">
          <button type="button" class="pay-method active" data-method="card">
            <i class="bi bi-credit-card-2-front"></i>
            Credit Card
          </button>
          <button type="button" class="pay-method" data-method="paypal">
            <i class="bi bi-paypal"></i>
            PayPal
          </button>
          <button type="button" class="pay-method" data-method="cod">
            <i class="bi bi-cash"></i>
            Cash on Delivery
          </button>
        </div>

        <!-- Card Fields -->
        <div id="pay_card" class="pay-fields">
          <div class="form-group">
            <label class="form-label">Card Number</label>
            <input type="text" name="card_number" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19"
              oninput="this.value=this.value.replace(/\D/g,'').replace(/(.{4})/g,'$1 ').trim()">
          </div>
          <div class="row-2">
            <div class="form-group">
              <label class="form-label">Expiry Date</label>
              <input type="text" name="expiry" class="form-control" placeholder="MM / YY" maxlength="7"
                oninput="let v=this.value.replace(/\D/g,'');if(v.length>2)v=v.substr(0,2)+' / '+v.substr(2);this.value=v">
            </div>
            <div class="form-group">
              <label class="form-label">CVV</label>
              <input type="text" name="cvv" class="form-control" placeholder="•••" maxlength="4" oninput="this.value=this.value.replace(/\D/g,'')">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Name on Card</label>
            <input type="text" name="card_name" class="form-control" placeholder="John Doe">
          </div>
        </div>

        <div id="pay_paypal" class="pay-fields" style="display:none">
          <div style="background:var(--c-surface2);border:1px solid var(--c-border);border-radius:var(--radius);padding:20px;text-align:center;color:var(--c-muted);font-size:.9rem">
            <i class="bi bi-paypal" style="font-size:2rem;color:#0070ba;display:block;margin-bottom:8px"></i>
            You will be redirected to PayPal after placing your order.
          </div>
        </div>

        <div id="pay_cod" class="pay-fields" style="display:none">
          <div style="background:var(--c-surface2);border:1px solid var(--c-border);border-radius:var(--radius);padding:20px;text-align:center;color:var(--c-muted);font-size:.9rem">
            <i class="bi bi-cash-stack" style="font-size:2rem;color:var(--c-success);display:block;margin-bottom:8px"></i>
            Pay with cash when your order is delivered. No upfront payment needed.
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:28px;font-size:1rem">
          <i class="bi bi-lock"></i> Place Order
        </button>
        <p style="text-align:center;font-size:.75rem;color:var(--c-muted);margin-top:12px">
          <i class="bi bi-shield-check" style="color:var(--c-success)"></i>
          Your payment info is encrypted and secure
        </p>
      </form>
    </div>

    <!-- RIGHT: ORDER SUMMARY -->
    <div>
      <div class="cart-summary">
        <div class="summary-title">Order Summary</div>
        <div id="checkoutItems" style="margin-bottom:16px"></div>
        <div class="summary-row">
          <span>Subtotal</span>
          <span class="val" id="checkoutSubtotal">$0.00</span>
        </div>
        <div class="summary-row" id="discountRow" style="display:none">
          <span>Discount</span>
          <span class="val" id="summaryDiscount" style="color:var(--c-success)">-$0.00</span>
        </div>
        <div class="summary-row">
          <span>Shipping</span>
          <span class="val" id="summaryShipping">—</span>
        </div>
        <div class="summary-row total">
          <span>Total</span>
          <span class="val" id="checkoutTotal">$0.00</span>
        </div>
        <div class="coupon-applied" id="couponDisplay" style="display:none"></div>

        <div style="margin-top:20px;display:flex;flex-direction:column;gap:8px">
          <div style="display:flex;align-items:center;gap:8px;font-size:.78rem;color:var(--c-muted)">
            <i class="bi bi-truck" style="color:var(--c-success)"></i> Fast worldwide delivery
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:.78rem;color:var(--c-muted)">
            <i class="bi bi-arrow-counterclockwise" style="color:var(--c-blue)"></i> 30-day return policy
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:.78rem;color:var(--c-muted)">
            <i class="bi bi-shield-check" style="color:var(--c-accent)"></i> Buyer protection included
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
