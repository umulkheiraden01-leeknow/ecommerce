<?php
session_start();
include 'db.php';

$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Products</h2>
<a href="cart.php">Go to Cart</a>

<div class="products">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="product">
        <img src="images/<?php echo $row['image']; ?>" width="120"><br>
        <h3><?php echo $row['name']; ?></h3>
        <p>$<?php echo $row['price']; ?></p>
        <a href="cart.php?id=<?php echo $row['id']; ?>">Add to Cart</a>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>