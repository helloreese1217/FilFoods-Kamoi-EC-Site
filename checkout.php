<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit();
}

if (empty($_SESSION['cart']) && !isset($_SESSION['last_order_id'])) {
    echo "<script>window.location.href = 'products.php';</script>";
    exit();
}

$success = false;
$error = '';


if (!empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user_id'];
    $cart = $_SESSION['cart'];
    $total_price = 0;


    foreach ($cart as $pid => $qty) {
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $product = $stmt->fetch();
        
        if ($product) {
            $total_price += ($product['price'] * $qty);
        }
    }

    try {
        $pdo->beginTransaction();

        $sql_order = "INSERT INTO orders (user_id, total_price, status, created_at) VALUES (?, ?, 'pending', NOW())";
        $stmt_order = $pdo->prepare($sql_order);
        $stmt_order->execute([$user_id, $total_price]);
        $order_id = $pdo->lastInsertId();

        $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt_item = $pdo->prepare($sql_item);

        foreach ($cart as $pid => $qty) {
            $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$pid]);
            $item = $stmt->fetch();
            if ($item) {
                $stmt_item->execute([$order_id, $pid, $qty, $item['price']]);
            }
        }

        $pdo->commit();
        
        unset($_SESSION['cart']);
        $success = true;
        $_SESSION['last_order_id'] = $order_id;

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Order processing failed. Please try again.";
    }
} elseif (isset($_SESSION['last_order_id'])) {
    $success = true;
    $order_id = $_SESSION['last_order_id'];
}
?>

<main class="site-container" style="grid-template-columns: 1fr !important;">
    <div class="main-content page-wrapper">
        <div class="content-card text-center fade-in-up" style="max-width: 600px; margin: 0 auto;">
        
        <?php if ($success): ?>
            
            <div class="status-icon" style="font-size: 4rem; margin-bottom: 20px;"></div>
            
            <h1 class="text-brand-blue mb-10" data-lang="order_confirmed">Order Confirmed!</h1>
            <p class="text-gray mb-30" data-lang="order_success_msg">
                Thank you! Your order has been placed successfully.
            </p>
            
            <div class="order-ref-box">
                <span style="display:block; font-size: 0.9rem; color: #666; margin-bottom: 5px;" data-lang="order_ref">Order Reference</span>
                <span class="order-ref-number">#<?php echo htmlspecialchars($order_id); ?></span>
            </div>

            <div style="margin-top: 30px;">
                <a href="products.php" class="hero-shop-btn" data-lang="continue_shopping">Continue Shopping</a>
            </div>

        <?php else: ?>
            
            <div class="status-icon" style="font-size: 4rem; margin-bottom: 20px;"></div>
            <h1 class="text-brand-red mb-10" data-lang="order_failed">Order Failed</h1>
            <p class="text-gray mb-30" data-lang="order_fail_msg"><?php echo htmlspecialchars($error); ?></p>
            <a href="cart.php" class="hero-shop-btn" data-lang="return_cart">Return to Cart</a>

        <?php endif; ?>
        
        </div>
    </div>
</main>

<?php 
if (isset($_SESSION['last_order_id'])) {
    unset($_SESSION['last_order_id']);
}
require_once 'includes/footer.php'; 
?>