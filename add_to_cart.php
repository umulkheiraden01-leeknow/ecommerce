<?php
session_start();

// Enable errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get data from form
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if ($product_id > 0 && $quantity > 0) {
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// DEBUG (temporary)
echo "<pre>";
print_r($_SESSION['cart']);
echo "</pre>";

// Redirect to cart
header("Location: cart.php");
exit;
?>