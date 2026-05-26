<?php
$current_cat = isset($_GET['cat']) ? $_GET['cat'] : '';
$is_all = (basename($_SERVER['PHP_SELF']) == 'products.php' && $current_cat == '');
?>

<aside class="sidebar-wrapper">
    <div class="sidebar-box glass-panel">
        <h3 class="sidebar-title" data-lang="categories">Categories</h3>
        <ul class="sidebar-menu">
            <li>
                <a href="products.php" class="<?php echo $is_all ? 'active' : ''; ?>" data-lang="shop">
                    All Products
                </a>
            </li>
            <li>
                <a href="products.php?cat=rice and noodles" class="<?php echo ($current_cat == 'rice and noodles') ? 'active' : ''; ?>">
                    <img src="assets/images/rice.png" class="cat-menu-icon" alt="Rice" loading="lazy" decoding="async">
                    <span data-lang="cat_rice">Rice & Noodles</span>
                </a>
            </li>
            <li>
                <a href="products.php?cat=sauce and mixes" class="<?php echo ($current_cat == 'sauce and mixes') ? 'active' : ''; ?>">
                    <img src="assets/images/sauce.png" class="cat-menu-icon" alt="Sauces" loading="lazy" decoding="async">
                    <span data-lang="cat_sauce">Sauces & Mixes</span>
                </a>
            </li>
            <li>
                <a href="products.php?cat=canned goods" class="<?php echo ($current_cat == 'canned goods') ? 'active' : ''; ?>">
                    <img src="assets/images/can.png" class="cat-menu-icon" alt="Canned" loading="lazy" decoding="async">
                    <span data-lang="cat_canned">Canned Goods</span>
                </a>
            </li>
            <li>
                <a href="products.php?cat=snacks and chips" class="<?php echo ($current_cat == 'snacks and chips') ? 'active' : ''; ?>">
                    <img src="assets/images/snack.png" class="cat-menu-icon" alt="Snacks" loading="lazy" decoding="async">
                    <span data-lang="cat_snacks">Snacks & Chips</span>
                </a>
            </li>
            <li>
                <a href="products.php?cat=drinks" class="<?php echo ($current_cat == 'drinks') ? 'active' : ''; ?>">
                    <img src="assets/images/drink.png" class="cat-menu-icon" alt="Drinks" loading="lazy" decoding="async">
                    <span data-lang="cat_drinks">Drinks</span>
                </a>
            </li>
            <li>
                <a href="products.php?cat=frozen foods" class="<?php echo ($current_cat == 'frozen foods') ? 'active' : ''; ?>">
                    <img src="assets/images/frozen.png" class="cat-menu-icon" alt="Frozen" loading="lazy" decoding="async">
                    <span data-lang="cat_frozen">Frozen Foods</span>
                </a>
            </li>
        </ul>
    </div>
</aside>