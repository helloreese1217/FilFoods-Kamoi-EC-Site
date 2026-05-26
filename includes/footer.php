<footer class="site-footer">
    <div class="footer-content">
        
        <div class="footer-brand">
            <h3 class="footer-brand-title">FilFoods <span class="text-gold">Kamoi</span></h3>
            <p class="footer-desc" data-lang="footer_desc">Bringing the authentic taste of the Philippines to your doorstep in Japan.</p>
        </div>

        <div class="footer-links">
            <h4 data-lang="shop">Shop</h4>
            <ul>
                <li><a href="products.php" data-lang="footer_all_products">All Products</a></li>
                <li><a href="cart.php" data-lang="footer_my_cart">My Cart</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h4 data-lang="support">Support</h4>
            <ul>
                <li><a href="contact.php" data-lang="footer_contact">Contact Us</a></li>
                <li><a href="faq.php" data-lang="faq">FAQ</a></li>
                <li><a href="privacy.php" data-lang="footer_privacy">Privacy Policy</a></li>
                <li><a href="terms.php" data-lang="footer_terms">Terms of Service</a></li>
                <li><a href="about.php" data-lang="about">About Us</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h4 data-lang="contact">Contact</h4>
            <ul>
                <li data-lang="footer_address">Yokohama, Kanagawa</li>
                <li>080-1234-5678</li>
            </ul>
        </div>

        <div class="footer-links">
            <h4 data-lang="footer_access">Access</h4>
            <ul>
                <li><a href="map.php" data-lang="map">Map</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h4 data-lang="follow_us">Follow Us</h4>
            <ul>
                <li><a href="https://www.facebook.com/FilFoodsKamoi" target="_blank" class="social-link-item">
                    <img src="assets/images/facebook.png" alt="Facebook" class="social-icon"> <span>Facebook</span>
                </a></li>
                <li><a href="#" target="_blank" class="social-link-item">
                    <img src="assets/images/instagram.png" alt="Instagram" class="social-icon"> <span>Instagram</span>
                </a></li>
            </ul>
        </div>

    </div>
    
    <div class="footer-copyright">
        &copy; <?php echo date('Y'); ?> <span data-lang="rights_reserved">FilFoods Kamoi. All rights reserved.</span>
    </div>
</footer>

<?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?>
    <a href="index.php" class="floating-action-btn desktop-only-btn" aria-label="Return to Home Page">
        <i class="fas fa-home"></i>
    </a>
<?php else: ?>
    <a href="#" class="floating-action-btn desktop-only-btn" aria-label="Back to Top">
        <i class="fas fa-arrow-up"></i>
    </a>
<?php endif; ?>

<a href="#" class="floating-action-btn mobile-only-btn" aria-label="Back to Top">
    <i class="fas fa-arrow-up"></i>
</a>
<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('active');
        
        if (menu.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }
    
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('mobileMenu');
        const btn = document.querySelector('.hamburger-menu-btn');
        
        if (menu.classList.contains('active') && 
            !menu.contains(event.target) && 
            !btn.contains(event.target)) {
            toggleMobileMenu();
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: "0px 0px -30px 0px" });

        document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));
    });
</script>
</body>
</html>