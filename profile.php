<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt_orders->execute([$user_id]);
$orders = $stmt_orders->fetchAll();
?>

<main class="site-container">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content page-wrapper">
        
        <div class="content-card fade-in-up">
            <div class="profile-header-row">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <div class="profile-info">
                    <h2 class="mb-small"><?php echo htmlspecialchars($user['name']); ?></h2>
                    <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <div class="profile-actions">
                     <a href="logout.php" class="logout-btn" data-lang="logout">Log Out</a>
                </div>
            </div>

            <div class="split-layout">
                <div>
                    <span class="form-label" data-lang="delivery_address">Delivery Address</span>
                    <p class="contact-value text-muted">
                        <?php echo !empty($user['address']) ? nl2br(htmlspecialchars($user['address'])) : 'No address set'; ?>
                    </p>
                </div>
                <div>
                    <span class="form-label" data-lang="member_since">Member Since</span>
                    <p class="contact-value text-muted">
                        <?php echo date('F Y', strtotime($user['created_at'])); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="fade-in-up">
            <h3 class="text-highlight-blue mb-medium" data-lang="order_history">Order History</h3>
            
            <?php if (count($orders) > 0): ?>
                <div class="content-card fade-in-up">
                    <table class="order-history-table"> 
                        <thead>
                            <tr>
                                <th data-lang="order_id">Order ID</th>
                                <th data-lang="date">Date</th>
                                <th data-lang="total">Total</th>
                                <th data-lang="status">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#<?php echo $order['id']; ?></strong></td>
                                <td class="text-muted"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td><strong>¥<?php echo number_format($order['total_price']); ?></strong></td>
                                <td>
                                    <span class="status-pill status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="content-card empty-state">
                    <span class="icon-large"></span>
                    <p class="mb-medium" data-lang="no_orders">You haven't placed any orders yet.</p>
                    <a href="products.php" class="hero-shop-btn" data-lang="start_shopping">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>
<?php require_once 'includes/footer.php'; ?>