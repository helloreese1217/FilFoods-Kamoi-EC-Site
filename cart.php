<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'includes/db.php';

if (isset($_POST['ajax_update'])) {
    $p_id = (int)$_POST['product_id'];
    $qty  = (int)$_POST['quantity'];
    if ($qty > 0) {
        $_SESSION['cart'][$p_id] = $qty;
    } else {
        unset($_SESSION['cart'][$p_id]);
    }
    
    $new_line_total = 0;
    $grand_total = 0;
    foreach ($_SESSION['cart'] as $id => $q) {
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $price = $stmt->fetchColumn();
        if ($price) {
            $line = $price * $q;
            $grand_total += $line;
            if ($id == $p_id) $new_line_total = $line;
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['line_total' => '¥' . number_format($new_line_total), 'grand_total' => '¥' . number_format($grand_total)]);
    exit;
}

require_once 'includes/header.php';
$grand_total = 0;
?>

<main class="site-container">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h2 class="products-page-title fade-in-up" data-lang="cart">Shopping Cart</h2>

        <?php if (!empty($_SESSION['cart'])): ?>
            <div> 
                <table class="cart-table fade-in-up">
                    <thead>
                        <tr>
                            <th data-lang="col_product">Product</th>
                            <th data-lang="col_price">Price</th>
                            <th data-lang="col_qty">Quantity</th>
                            <th data-lang="col_subtotal">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $product_id => $quantity):
                            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                            $stmt->execute([$product_id]);
                            $product = $stmt->fetch();
                            if ($product): 
                                $line_total = $product['price'] * $quantity;
                                $grand_total += $line_total;
                        ?>
                        <tr>
                            <td>
                                <div class="cart-item-flex">
                                    <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" class="cart-item-thumb" loading="lazy" decoding="async">
                                    <span class="cart-item-title dynamic-text" 
                                          data-en="<?php echo htmlspecialchars($product['name']); ?>" 
                                          data-jp="<?php echo !empty($product['name_jp']) ? htmlspecialchars($product['name_jp']) : htmlspecialchars($product['name']); ?>">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </span>
                                </div>
                            </td>
                            <td>¥<?php echo number_format($product['price']); ?></td>
                            <td>
                                <div class="mobile-qty-wrapper" style="display:flex; justify-content: flex-end;">
                                    <button class="qty-btn" onclick="changeQty(<?php echo $product_id; ?>, -1)" style="width:30px; height:30px;">-</button>
                                    <input type="number" id="qty-<?php echo $product_id; ?>" value="<?php echo $quantity; ?>" style="width:40px; text-align:center; border:none;" readonly>
                                    <button class="qty-btn" onclick="changeQty(<?php echo $product_id; ?>, 1)" style="width:30px; height:30px;">+</button>
                                </div>
                            </td>
                            <td class="cart-subtotal">
                                <span id="line-total-<?php echo $product_id; ?>">¥<?php echo number_format($line_total); ?></span>
                            </td>
                            <td>
                                <form action="add_to_cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    <button type="submit" name="remove_from_cart" class="cart-remove-link">&times;</button>
                                </form>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                </table>

                <div class="cart-summary-box fade-in-up">
                    <p class="text-muted" style="font-size: 1.1rem;"><span data-lang="subtotal">Subtotal</span>: <span id="cart-subtotal-display" style="font-weight:bold; color:var(--brand-dark);">¥<?php echo number_format($grand_total); ?></span></p>
                    <div class="cart-grand-total"><span data-lang="total_label">Total:</span> <span id="cart-grand-total">¥<?php echo number_format($grand_total); ?></span></div>
                    <a href="checkout.php" class="hero-shop-btn" data-lang="checkout">Proceed to Checkout →</a>
                </div>
            </div>
        <?php else: ?>
            <div class="glass-panel cart-empty-panel fade-in-up">
                <span class="empty-cart-icon"></span>
                <h3 class="cart-empty-text" data-lang="empty_cart">Your cart is currently empty.</h3>
                <a href="products.php" class="hero-shop-btn" data-lang="continue_shopping">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
let timer = null;
function changeQty(id, change) {
    let input = document.getElementById('qty-' + id);
    let val = parseInt(input.value) + change;
    if (val < 1) return;
    input.value = val;
    
    clearTimeout(timer);
    timer = setTimeout(() => {
        let fd = new FormData();
        fd.append('ajax_update', '1');
        fd.append('product_id', id);
        fd.append('quantity', val);
        
        fetch('cart.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            document.getElementById('line-total-' + id).innerText = data.line_total;
            document.getElementById('cart-subtotal-display').innerText = data.grand_total;
            document.getElementById('cart-grand-total').innerText = data.grand_total;
        });
    }, 300);
}
</script>
<?php require_once 'includes/footer.php'; ?>