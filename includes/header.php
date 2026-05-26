<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FilFoods Kamoi</title>
    <link rel="stylesheet" href="assets/css/mystyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="assets/images/logo2.png" type="image/png">
</head>
<body>

<header>
    <nav>
        <div class="logo">
            <a href="index.php"><img src="assets/images/logo.png" alt="Logo" class="nav-logo-img" decoding="async"></a>
        </div>

        <div class="search-container">
            <form action="products.php" method="GET">
                <input type="text" name="search" placeholder="Search for products..." data-lang="search_placeholder">
                <button type="submit" class="search-btn"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="nav-links">
            <a href="index.php" data-lang="home">Home</a>
            <a href="products.php" data-lang="shop">Shop</a>
            <a href="cart.php" data-lang="cart">Cart</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="dropdown">
                    <a href="profile.php">
                        <span data-lang="my_account">My Account</span>
                    </a>
                    <div class="dropdown-content">
                        <a href="profile.php" data-lang="profile">My Profile</a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" data-lang="logout">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" data-lang="login">Login</a>
            <?php endif; ?>
        </div>

        <button id="lang-toggle-btn" class="lang-btn" onclick="toggleLang()">
            JP
        </button>

        <button class="hamburger-menu-btn" onclick="toggleMobileMenu()">☰</button>
    </nav>

    <script src="assets/js/jap.js"></script> 
    <script>
        function toggleLang() {
            const current = localStorage.getItem('site_lang') || 'en';
            const newLang = current === 'en' ? 'jp' : 'en';
            changeLanguage(newLang);
        }
    </script>

    <div id="mobileMenu" class="mobile-nav-overlay">
        <div class="mobile-nav-header">
            <h3 data-lang="menu_title">Menu</h3>
            <button class="close-menu-btn" onclick="toggleMobileMenu()">&times;</button>
        </div>

        <div class="mobile-nav-content">
            <div class="mobile-section">
                <h4 data-lang="account_shop">Account & Shop</h4>
                <a href="index.php" data-lang="home">Home</a>
                <a href="products.php" data-lang="shop">Shop All</a>
                <a href="cart.php" data-lang="cart">Cart</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" data-lang="profile">My Account</a>
                    <a href="logout.php" data-lang="logout">Logout</a>
                <?php else: ?>
                    <a href="login.php" data-lang="login">Login / Register</a>
                <?php endif; ?>
            </div>

            <hr class="mobile-nav-hr">

            <div class="mobile-section">
                <h4 data-lang="categories">Categories</h4>
                <a href="products.php?cat=rice and noodles">
                    <img src="assets/images/rice.png" class="cat-menu-icon" alt="Rice" loading="lazy" decoding="async">
                    <span data-lang="cat_rice">Rice & Noodles</span>
                </a>
                <a href="products.php?cat=sauce and mixes">
                    <img src="assets/images/sauce.png" class="cat-menu-icon" alt="Sauces" loading="lazy" decoding="async">
                    <span data-lang="cat_sauce">Sauces & Mixes</span>
                </a>
                <a href="products.php?cat=canned goods">
                    <img src="assets/images/can.png" class="cat-menu-icon" alt="Canned" loading="lazy" decoding="async">
                    <span data-lang="cat_canned">Canned Goods</span>
                </a>
                <a href="products.php?cat=snacks and chips">
                    <img src="assets/images/snack.png" class="cat-menu-icon" alt="Snacks" loading="lazy" decoding="async">
                    <span data-lang="cat_snacks">Snacks & Chips</span>
                </a>
                <a href="products.php?cat=drinks">
                    <img src="assets/images/drink.png" class="cat-menu-icon" alt="Drinks" loading="lazy" decoding="async">
                    <span data-lang="cat_drinks">Drinks</span>
                </a>
                <a href="products.php?cat=frozen foods">
                    <img src="assets/images/frozen.png" class="cat-menu-icon" alt="Frozen" loading="lazy" decoding="async">
                    <span data-lang="cat_frozen">Frozen Foods</span>
                </a>
            </div>

            <hr class="mobile-nav-hr">

            <div class="mobile-section">
                <h4 data-lang="support">Support</h4>
                <a href="about.php" data-lang="about">About Us</a>
                <a href="faq.php" data-lang="faq">FAQ</a>
                <a href="contact.php" data-lang="contact">Contacts</a>
                <a href="map.php" data-lang="map">Map</a>
            </div>
            
            <hr class="mobile-nav-hr">
            
            <div class="mobile-section">
                <h4 data-lang="follow_us">Follow Us</h4>
                <a href="https://www.facebook.com/FilFoodsKamoi" target="_blank">
                    <img src="assets/images/facebook.png" alt="Facebook" class="social-icon"> 
                    <span>Facebook</span>
                </a>
                <a href="#" target="_blank">
                    <img src="assets/images/instagram.png" alt="Instagram" class="social-icon"> 
                    <span>Instagram</span>
                </a>
            </div>

        </div>
    </div>
</header>