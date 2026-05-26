<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['add_to_cart'])) {
    
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity   = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    if ($product_id === 0) {
        header("Location: products.php");
        exit();
    }
    
    if ($quantity <= 0) {
        $quantity = 1;
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: cart.php");
    exit();

} elseif (isset($_POST['remove_from_cart'])) {
    
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }

    header("Location: cart.php");
    exit();
}
?>