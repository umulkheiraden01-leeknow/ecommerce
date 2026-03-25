<?php
require_once 'includes/db.php';
$pageTitle = 'Home';

// Fetch products
$stmt = $pdo->query("SELECT p.*, c.category_name 
                     FROM products p 
                     LEFT JOIN categories c ON p.category_id = c.category_id 
                     LIMIT 12");
$products = $stmt->fetchAll();

include 'includes/header.php';
?>

<h1 class="page-title">Featured Products</h1>

<div class="products-grid">
    <?php foreach($products as $product): ?>
    <div class="product-card">
        <div class="product-image">
            <?php if($product['image_url']): ?>
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($product['product_name']); ?>">
            <?php else: ?>
                📷
            <?php endif; ?>
        </div>
        <div class="product-info">
            <div class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></div>
            <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                <input type="number" name="quantity" value="1" min="1" 
                       max="<?php echo $product['stock_quantity']; ?>" class="quantity-input mb-2">
                <button type="submit" class="btn">Add to Cart</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>