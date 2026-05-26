<?php
require_once 'includes/db.php'; 
require_once 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $address  = trim($_POST['address']);

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $message = '<div class="alert-message alert-error">Email already registered! <a href="login.php" style="font-weight:bold;">Login here</a></div>';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, address) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$name, $email, $hashed_password, $address])) {
            $message = '<div class="alert-message alert-success">Account created successfully! Redirecting...</div>';
            echo "<script>setTimeout(function(){ window.location.href='login.php'; }, 2000);</script>";
        } else {
            $message = '<div class="alert-message alert-error">Database error. Please try again.</div>';
        }
    }
}
?>

<div class="auth-wrapper">
    <div class="content-card fade-in-up" style="width: 100%; max-width: 500px;">
        
        <div class="text-center mb-30">
            <h1 class="text-brand-blue mb-10" data-lang="create_account">Create Account</h1>
            <p class="text-gray" data-lang="register_desc">Join us for fast delivery & exclusive deals.</p>
        </div>

        <?php if (!empty($message)) echo $message; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label class="form-label" data-lang="fullname_label">Full Name</label>
                <input type="text" name="name" required class="form-input" placeholder="e.g. Maria Clara" data-lang="name_placeholder">
            </div>

            <div class="form-group">
                <label class="form-label" data-lang="email_label">Email Address</label>
                <input type="email" name="email" required class="form-input" placeholder="name@email.com" data-lang="email_placeholder">
            </div>

            <div class="form-group">
                <label class="form-label" data-lang="password_label">Password</label>
                <input type="password" name="password" required class="form-input" placeholder="Create a strong password" data-lang="password_placeholder">
            </div>
            
            <div class="form-group">
                <label class="form-label" data-lang="address_label">Delivery Address</label>
                <textarea name="address" required class="form-input form-textarea" placeholder="Building, Street, City, Postal Code..." data-lang="address_placeholder"></textarea>
            </div>

            <button type="submit" class="hero-shop-btn btn-full" data-lang="create_account">
                Create Account
            </button>
        </form>

        <p class="text-center mt-30 text-gray">
            <span data-lang="have_account">Already have an account?</span> <a href="login.php" class="text-brand-blue" style="font-weight: 700;" data-lang="login_link">Login here</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>