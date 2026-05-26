<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); 
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        $error_message = "Invalid email or password.";
    }
}
?>

<div class="auth-wrapper">
    <div class="content-card fade-in-up" style="width: 100%; max-width: 450px;">
        
        <div class="text-center mb-30">
            <h1 class="text-brand-blue mb-10" data-lang="welcome_back">Welcome Back</h1>
            <p class="text-gray" data-lang="login_desc">Login to manage your orders.</p>
        </div>

        <?php if ($error_message): ?>
            <div class="alert-message alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label class="form-label" data-lang="email_label">Email Address</label>
                <input type="email" name="email" required class="form-input" placeholder="name@email.com" data-lang="email_placeholder">
            </div>
            
            <div class="form-group">
                <label class="form-label" data-lang="password_label">Password</label>
                <input type="password" name="password" required class="form-input" placeholder="••••••" data-lang="password_placeholder">
            </div>

            <button type="submit" class="hero-shop-btn btn-full" data-lang="login">
                Login
            </button>
        </form>

        <p class="text-center mt-30 text-gray">
            <span data-lang="no_account">Don't have an account?</span> <a href="register.php" class="text-brand-blue" style="font-weight: 700;" data-lang="register_link">Register here</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>