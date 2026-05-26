<?php
require_once 'includes/db.php';
require_once 'includes/header.php';


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();


if (!$product) {
    echo "<script>window.location.href='products.php';</script>";
    exit();
}
?>

<main class="site-container">
    
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        
        <a href="products.php" class="back-link fade-in-up" data-lang="back_shop">
            ← Back to Shop
        </a>

        <div class="glass-panel product-view-container fade-in-up">
            
            <div class="product-view-img">
                <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" fetchpriority="high" decoding="async">
            </div>

            <div class="product-view-info">

                <h1 class="dynamic-text" 
                    data-en="<?php echo htmlspecialchars($product['name']); ?>" 
                    data-jp="<?php echo !empty($product['name_jp']) ? htmlspecialchars($product['name_jp']) : htmlspecialchars($product['name']); ?>">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>
                
                <p class="product-price-lg">¥<?php echo number_format($product['price']); ?></p>

                <p class="product-desc dynamic-text"
                   data-en="<?php echo !empty($product['description']) ? htmlspecialchars($product['description']) : 'No description available.'; ?>"
                   data-jp="<?php echo !empty($product['description_jp']) ? htmlspecialchars($product['description_jp']) : (!empty($product['description']) ? htmlspecialchars($product['description']) : '説明はありません。'); ?>">
                    <?php echo !empty($product['description']) ? htmlspecialchars($product['description']) : 'No description available.'; ?>
                </p>

                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <div class="qty-wrapper-lg">
                        <button type="button" class="qty-btn-lg minus">-</button>
                        <input type="number" name="quantity" value="1" min="1" max="50" class="qty-input-lg" readonly>
                        <button type="button" class="qty-btn-lg plus">+</button>
                    </div>

                    <button type="submit" name="add_to_cart" class="hero-shop-btn btn-add-cart-lg" data-lang="add_to_cart">
                        Add to Cart
                    </button>
                </form>

                <div class="stock-badges">
                    <span data-lang="in_stock">In Stock</span>
                    <span data-lang="fast_ship_badge">Fast Shipping</span>
                    <span data-lang="auth_badge">Authentic</span>
                </div>

            </div>
        </div>

    </div>
</main>
<script>
    const wrapper = document.querySelector('.qty-wrapper-lg');
    if (wrapper) {
        const input = wrapper.querySelector('input');
        const btns = wrapper.querySelectorAll('button');

        btns.forEach(btn => {
            btn.addEventListener('click', () => {
                let val = parseInt(input.value);
                if (btn.classList.contains('plus')) {
                    if (val < 50) val++;
                } else {
                    if (val > 1) val--;
                }
                input.value = val;
            });
        });
    }
</script>

<?php require 'includes/footer.php'; ?>