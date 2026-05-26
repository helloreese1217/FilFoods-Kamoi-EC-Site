<?php
require 'includes/db.php'; 
require 'includes/header.php'; 

$search = isset($_GET['search']) ? trim($_GET['search']) : null;
$cat    = isset($_GET['cat']) ? $_GET['cat'] : null;

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR name_jp LIKE ?");
    $stmt->execute(['%' . $search . '%', '%' . $search . '%']);
    $title = "Search: " . htmlspecialchars($search);
} elseif ($cat) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->execute([$cat]);
    $title = ucwords(str_replace('-', ' ', $cat));
} else {
    $stmt = $pdo->query("SELECT * FROM products");
    $title = "All Products";
}
$products = $stmt->fetchAll();

$data_lang_attr = '';
if (!$search && !$cat) {
    $data_lang_attr = 'data-lang="all_products"';
} elseif ($cat) {
    $cat_lower = strtolower($cat);
    $mapping = [
        'rice and noodles' => 'cat_rice',
        'sauce and mixes'  => 'cat_sauce',
        'frozen foods'     => 'cat_frozen',
        'frozen goods'     => 'cat_frozen',
        'drinks'           => 'cat_drinks',
        'snacks and chips' => 'cat_snacks',
        'canned goods'     => 'cat_canned',
    ];
    if (isset($mapping[$cat_lower])) {
        $data_lang_attr = 'data-lang="' . $mapping[$cat_lower] . '"';
    }
}
?>

<main>
    <div class="site-container">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main-content">
            <h2 class="products-page-title fade-in-up" <?php echo $data_lang_attr; ?>>
                <?php 
                if ($search) {
                    echo '<span data-lang="search_result_title">Search: </span> ' . htmlspecialchars($search);
                } else {
                    echo $title;
                }
                ?>
            </h2>
            <div class="products-grid">
                <?php if ($products): ?>
                    <?php foreach ($products as $p): ?>
                        <div class="card fade-in-up">
                            <a href="product-details.php?id=<?php echo $p['id']; ?>" class="card-main-link">
                                <div class="card_img">
                                    <img src="assets/images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" loading="lazy" decoding="async">
                                </div>
                                <div class="card_cont">
                                    <h3 class="dynamic-text" 
                                        data-en="<?php echo htmlspecialchars($p['name']); ?>" 
                                        data-jp="<?php echo !empty($p['name_jp']) ? htmlspecialchars($p['name_jp']) : htmlspecialchars($p['name']); ?>">
                                        <?php echo htmlspecialchars($p['name']); ?>
                                    </h3>
                                    <p class="product-price">¥<?php echo number_format($p['price']); ?></p>
                                </div>
                            </a>
                            
                            <div class="card-form-container">
                                <form action="add_to_cart.php" method="POST" class="card-actions">
                                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                    
                                    <div class="card-qty-wrapper">
                                        <button type="button" class="card-qty-btn minus">-</button>
                                        <input type="number" name="quantity" value="1" min="1" max="99" class="qty-input-card" readonly>
                                        <button type="button" class="card-qty-btn plus">+</button>
                                    </div>

                                    <button type="submit" name="add_to_cart" class="quick-add-btn static-btn">+</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p data-lang="no_products">No products found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
    const qtyButtons = document.querySelectorAll('.card-qty-btn');
    qtyButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const wrapper = this.parentElement;
            const input = wrapper.querySelector('.qty-input-card');
            let val = parseInt(input.value);
            if (this.classList.contains('plus')) {
                if (val < 99) val++;
            } else {
                if (val > 1) val--;
            }
            input.value = val;
        });
    });
</script>
<?php require 'includes/footer.php'; ?>