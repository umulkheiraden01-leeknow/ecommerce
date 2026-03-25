<?php
session_start();
error_reporting(0);
require_once 'includes/db.php';

$cart_items = [];
$total = 0;

// Check if cart has items
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll();
    
    foreach($products as $product) {
        $qty = $_SESSION['cart'][$product['product_id']];
        $cart_items[] = [
            'product' => $product,
            'quantity' => $qty,
            'subtotal' => $product['price'] * $qty
        ];
        $total += $product['price'] * $qty;
    }
}

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_cart'])) {
        foreach($_POST['quantity'] as $product_id => $qty) {
            if($qty > 0) {
                $_SESSION['cart'][$product_id] = intval($qty);
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        header("Location: cart.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - MyStore</title>
</head>
<body>
    <div class="header">
        <strong>MyStore</strong> | 
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>

    <div class="cart-container">
        <h1>Shopping Cart</h1>
        
        <?php if(empty($cart_items)): ?>
            <div class="empty-cart">
                <h2>🛒 Your cart is empty</h2>
                <p>Looks like you haven't added anything yet.</p>
                <a href="index.php" class="btn">Start Shopping →</a>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <?php foreach($cart_items as $item): ?>
                <div class="cart-item">
                    <?php if(!empty($item['product']['image'])): ?>
                        <img src="<?php echo htmlspecialchars($item['product']['image']); ?>" alt="">
                    <?php else: ?>
                        <div style="width: 80px; height: 80px; background: #ddd; display: flex; align-items: center; justify-content: center;">📷</div>
                    <?php endif; ?>
                    
                    <div class="item-details">
                        <h3><?php echo htmlspecialchars($item['product']['product_name']); ?></h3>
                        <p class="price">$<?php echo number_format($item['product']['price'], 2); ?> each</p>
                    </div>
                    
                    <input type="number" name="quantity[<?php echo $item['product']['product_id']; ?>]" 
                           value="<?php echo $item['quantity']; ?>" min="0" style="width: 60px;">
                    
                    <div style="min-width: 100px; text-align: right;">
                        <strong>$<?php echo number_format($item['subtotal'], 2); ?></strong>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="total">
                    Total: $<?php echo number_format($total, 2); ?>
                </div>
                
                <div style="text-align: right; margin-top: 20px;">
                    <button type="submit" name="update_cart" class="btn">Update Cart</button>
                    <a href="checkout.php" class="btn" style="text-decoration: none; margin-left: 10px;">Checkout</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>