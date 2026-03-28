let cart        = JSON.parse(localStorage.getItem('primeCart'))     || [];
let appliedCoupon = JSON.parse(localStorage.getItem('primeCoupon')) || null;
let couponData  = JSON.parse(localStorage.getItem('primeCouponData')) || null;


function saveCart() {
    localStorage.setItem('primeCart',      JSON.stringify(cart));
    localStorage.setItem('primeCoupon',    JSON.stringify(appliedCoupon));
    localStorage.setItem('primeCouponData', JSON.stringify(couponData));
    updateCartCount();
}

function updateCartCount() {
    const count = cart.reduce((s, i) => s + i.qty, 0);
    document.querySelectorAll('#cartCount').forEach(el => {
        el.textContent    = count;
        el.style.display  = count > 0 ? 'inline-flex' : 'none';
    });
}


function addToCart(id, name, price, img = '', category = '') {
    const existing = cart.find(i => i.id === id);

    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ id, name, price: parseFloat(price), img, category, qty: 1 });
    }

    saveCart();
    showToast(`<strong>${name}</strong> added to cart`, 'success', '🛒');

    const btn = document.querySelector(`[data-cart-id="${id}"]`);
    if (btn) {
        btn.classList.add('added');
        btn.innerHTML = '<i class="bi bi-check2"></i> Added';
        setTimeout(() => {
            btn.classList.remove('added');
            btn.innerHTML = '<i class="bi bi-cart-plus"></i> Add to Cart';
        }, 1500);
    }
}

function removeFromCart(id) {
    cart = cart.filter(i => i.id !== id);
    saveCart();
    renderCart();
}

function updateQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (!item) return;
    item.qty = Math.max(1, item.qty + delta);
    saveCart();
    renderCart();
}

function clearCart() {
    cart          = [];
    appliedCoupon = null;
    couponData    = null;
    saveCart();
    renderCart();
}


function getSubtotal() {
    return cart.reduce((s, i) => s + i.price * i.qty, 0);
}

function getDiscount() {
    if (!appliedCoupon || !couponData) return 0;
    if (couponData.type === 'percent') return getSubtotal() * couponData.discount / 100;
    return Math.min(couponData.discount, getSubtotal());
}

function getShipping() {
    const sub = getSubtotal();
    if (sub === 0) return 0;
    return sub >= 50 ? 0 : 4.99;
}

function getTotal() {
    return Math.max(0, getSubtotal() - getDiscount() + getShipping());
}


function applyCoupon(code) {
    code = (code || '').trim().toUpperCase();
    if (!code) return showToast('Enter a coupon code', 'error', '❌');
    if (cart.length === 0) return showToast('Add items to cart first', 'error', '❌');

    const base = document.querySelector('meta[name="base-url"]')?.content || '';

    fetch(base + 'api_coupon.php?code=' + encodeURIComponent(code))
        .then(r => r.json())
        .then(data => {
            if (!data.valid) {
                showToast(data.message || 'Invalid coupon code', 'error', '❌');
                return;
            }
            appliedCoupon = data.code;
            couponData    = { discount: data.discount, type: data.type, label: data.label };
            saveCart();
            renderCart();
            showToast(`Coupon "${data.code}" applied — ${data.label}!`, 'success', '🎉');
        })
        .catch(() => showToast('Could not validate coupon. Try again.', 'error', '❌'));
}

function removeCoupon() {
    appliedCoupon = null;
    couponData    = null;
    saveCart();
    renderCart();
    showToast('Coupon removed', 'info', 'ℹ️');
}


function renderCart() {
    const container  = document.getElementById('cartItems');
    const emptyState = document.getElementById('cartEmpty');
    const cartLayout = document.getElementById('cartLayout');
    if (!container) return;

    if (cart.length === 0) {
        if (emptyState) emptyState.style.display = 'block';
        if (cartLayout) cartLayout.style.display = 'none';
        updateSummary();
        return;
    }

    if (emptyState) emptyState.style.display = 'none';
    if (cartLayout) cartLayout.style.display = 'grid';

    container.innerHTML = cart.map(item => `
        <div class="cart-item">
            <img class="cart-item-img"
                src="${item.img || 'https://via.placeholder.com/68'}"
                alt="${escHtml(item.name)}"
                onerror="this.src='https://via.placeholder.com/68'">
            <div>
                <div class="cart-item-name">${escHtml(item.name)}</div>
                <div class="cart-item-cat">${escHtml(item.category || 'General')}</div>
                <div style="color:var(--c-accent);font-weight:600;font-size:.82rem;margin-top:3px">
                    $${item.price.toFixed(2)} each
                </div>
            </div>
            <div class="qty-control">
                <button class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
                <span class="qty-val">${item.qty}</span>
                <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
            </div>
            <div class="cart-item-subtotal">$${(item.price * item.qty).toFixed(2)}</div>
            <button class="cart-item-remove" onclick="removeFromCart(${item.id})" title="Remove">
                <i class="bi bi-trash3"></i>
            </button>
        </div>
    `).join('');

    updateSummary();
}

function updateSummary() {
    const subtotal = getSubtotal();
    const discount = getDiscount();
    const shipping = getShipping();
    const total    = getTotal();

    setText('summarySubtotal', `$${subtotal.toFixed(2)}`);
    setText('summaryShipping', shipping === 0
        ? '<span style="color:var(--c-success)">Free</span>'
        : `$${shipping.toFixed(2)}`);
    setText('summaryTotal',    `$${total.toFixed(2)}`);
    setText('checkoutTotal',   `$${total.toFixed(2)}`);
    setText('checkoutSubtotal',`$${subtotal.toFixed(2)}`);

    const couponRow     = document.getElementById('couponRow');
    const couponDisplay = document.getElementById('couponDisplay');
    const discountRow   = document.getElementById('discountRow');

    if (appliedCoupon && couponData) {
        if (couponRow)     couponRow.style.display     = 'none';
        if (couponDisplay) {
            couponDisplay.style.display = 'flex';
            couponDisplay.innerHTML = `
                <span>🎟️ <span class="code">${appliedCoupon}</span> — ${couponData.label}</span>
                <button class="remove-coupon" onclick="removeCoupon()" title="Remove coupon">✕</button>
            `;
        }
        if (discountRow) {
            discountRow.style.display = 'flex';
            setText('summaryDiscount', `-$${discount.toFixed(2)}`);
        }
    } else {
        if (couponRow)     couponRow.style.display     = 'block';
        if (couponDisplay) couponDisplay.style.display = 'none';
        if (discountRow)   discountRow.style.display   = 'none';
    }

    const freeBar = document.getElementById('freeShippingBar');
    if (freeBar) {
        const threshold = 50;
        const pct       = Math.min(100, (subtotal / threshold) * 100);
        freeBar.style.width = pct + '%';
        const msg = document.getElementById('freeShippingMsg');
        if (msg) {
            msg.textContent = subtotal >= threshold
                ? '🎉 You have free shipping!'
                : `Add $${(threshold - subtotal).toFixed(2)} more for free shipping`;
        }
    }
}

function renderCheckoutSummary() {
    const el = document.getElementById('checkoutItems');
    if (!el) return;

    if (cart.length === 0) {
        el.innerHTML = '<p style="color:var(--c-muted);font-size:.85rem">No items in cart</p>';
    } else {
        el.innerHTML = cart.map(i => `
            <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--c-border)">
                <img src="${i.img}"
                    style="width:42px;height:42px;border-radius:8px;object-fit:cover;background:var(--c-surface2);flex-shrink:0"
                    onerror="this.src='https://via.placeholder.com/42'">
                <div style="flex:1;min-width:0">
                    <div style="font-size:.82rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        ${escHtml(i.name)}
                    </div>
                    <div style="font-size:.75rem;color:var(--c-muted)">Qty: ${i.qty}</div>
                </div>
                <div style="font-weight:600;font-size:.88rem;white-space:nowrap">
                    $${(i.price * i.qty).toFixed(2)}
                </div>
            </div>
        `).join('');
    }

    updateSummary();
}


function showToast(msg, type = 'info', icon = 'ℹ️') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container    = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    const toast       = document.createElement('div');
    toast.className   = `toast ${type}`;
    toast.innerHTML   = `<span class="toast-icon">${icon}</span><span>${msg}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'toastIn .3s ease reverse both';
        setTimeout(() => toast.remove(), 280);
    }, 2800);
}

function setText(id, html) {
    const el = document.getElementById(id);
    if (el) el.innerHTML = html;
}

function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}


document.addEventListener('DOMContentLoaded', () => {

    updateCartCount();
    renderCart();
    renderCheckoutSummary();


    const couponForm = document.getElementById('couponForm');
    if (couponForm) {
        couponForm.addEventListener('submit', e => {
            e.preventDefault();
            const input = document.getElementById('couponInput');
            if (input) {
                applyCoupon(input.value);
                input.value = '';
            }
        });
    }


    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', e => {
            e.preventDefault();

            if (cart.length === 0) {
                return showToast('Your cart is empty!', 'error', '❌');
            }

            const getValue = name => (checkoutForm.elements[name]?.value || '').trim();

            if (!getValue('first_name') || !getValue('last_name') || !getValue('email') ||
                !getValue('address') || !getValue('city') || !getValue('zip')) {
                return showToast('Please fill in all required fields', 'error', '❌');
            }

            const activePayMethod = document.querySelector('.pay-method.active');
            const paymentMethod   = activePayMethod?.dataset?.method || 'card';

            const payload = {
                first_name:     getValue('first_name'),
                last_name:      getValue('last_name'),
                email:          getValue('email'),
                phone:          getValue('phone'),
                address:        getValue('address'),
                city:           getValue('city'),
                state:          getValue('state'),
                zip:            getValue('zip'),
                country:        getValue('country'),
                payment_method: paymentMethod,
                coupon:         appliedCoupon || '',
                items:          cart,
            };

            const submitBtn      = checkoutForm.querySelector('[type=submit]');
            submitBtn.disabled   = true;
            submitBtn.innerHTML  = '<i class="bi bi-hourglass-split"></i> Placing Order…';

            const base = document.querySelector('meta[name="base-url"]')?.content || '';

            fetch(base + 'api_order.php', {
                method:  'POST',
                headers: { 'Content-Type': 'application/json' },
                body:    JSON.stringify(payload),
            })
                .then(r => r.json())
                .then(data => {
                    if (!data.success) {
                        showToast(data.message || 'Order failed. Try again.', 'error', '❌');
                        submitBtn.disabled  = false;
                        submitBtn.innerHTML = '<i class="bi bi-lock"></i> Place Order';
                        return;
                    }
                    clearCart();
                    const successDiv = document.getElementById('orderSuccess');
                    const formDiv    = document.getElementById('checkoutFormWrap');
                    if (successDiv && formDiv) {
                        formDiv.style.display   = 'none';
                        successDiv.style.display = 'block';
                        setText('orderId', data.orderId);
                    }
                })
                .catch(() => {
                    showToast('Network error. Please try again.', 'error', '❌');
                    submitBtn.disabled  = false;
                    submitBtn.innerHTML = '<i class="bi bi-lock"></i> Place Order';
                });
        });
    }


    const toggler    = document.getElementById('navToggler');
    const mobileMenu = document.getElementById('mobileMenu');
    if (toggler && mobileMenu) {
        toggler.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
        });
    }


    document.querySelectorAll('.pay-method').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.pay-method').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.pay-fields').forEach(f => f.style.display = 'none');
            const fields = document.getElementById('pay_' + btn.dataset.method);
            if (fields) fields.style.display = 'block';
        });
    });

});
