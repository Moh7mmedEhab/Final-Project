</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-grid">

            <div>
                <div class="footer-brand">Prime<span>Cart</span></div>
                <p class="footer-desc">Your one-stop destination for premium products. Fast worldwide delivery, easy returns, and 24/7 support.</p>
                <div class="social-links" style="margin-top:14px">
                    <a href="https://wa.me/+201062089220/" aria-label="Whatsapp"><i class="bi bi-whatsapp"></i></a>
                    <a href="https://www.linkedin.com/in/mohammedehab-/" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="mailto:pro.mohammedehab@gmail.com" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
                </div>
            </div>

            <div>
                <div class="footer-heading">Shop</div>
                <ul class="footer-links">
                    <li><a href="<?php echo isset($base) ? $base : ''; ?>products.php">All Products</a></li>
                    <li><a href="<?php echo isset($base) ? $base : ''; ?>products.php?cat=electronics">Electronics</a></li>
                    <li><a href="<?php echo isset($base) ? $base : ''; ?>products.php?cat=clothing">Clothing</a></li>
                    <li><a href="<?php echo isset($base) ? $base : ''; ?>products.php?cat=accessories">Accessories</a></li>
                </ul>
            </div>

            <div>
                <div class="footer-heading">Company</div>
                <ul class="footer-links">
                    <li><a href="<?php echo isset($base) ? $base : ''; ?>about.php">About Us</a></li>
                    <li><a href="<?php echo isset($base) ? $base : ''; ?>contact.php">Contact</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                </ul>
            </div>

            <div>
                <div class="footer-heading">Support</div>
                <ul class="footer-links">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <span>&copy; <?php echo date('Y'); ?> PrimeCart. All rights reserved.</span>
        </div>
    </div>
</footer>

<div id="toast-container"></div>

<script src="<?php
    $sp = $_SERVER['PHP_SELF'] ?? '';
    echo (strpos($sp, '/admin/') !== false || strpos($sp, '/orders/') !== false) ? '../' : '';
?>assets/js/cart.js"></script>

</body>
</html>
