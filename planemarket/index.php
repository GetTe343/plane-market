<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Read products from the MySQL database instead of from a CSV file.
$products = $conn->query('SELECT * FROM products ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Plane Market</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>

<section class="hero">
    <h1>Oddity Bazaar: Plane Market</h1>
    <?php if (is_logged_in()): ?>
        <!-- Requirement: show that the user is logged in. -->
        <p class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <p class="role">Role: <?php echo htmlspecialchars($_SESSION['role']); ?></p>
    <?php else: ?>
        <p class="welcome">Please login to use the shopping cart.</p>
    <?php endif; ?>
</section>

<main class="products">
    <?php while ($product = $products->fetch_assoc()): ?>
        <div class="card">
            <div class="plane-icon">✈️</div>
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <p class="category"><?php echo htmlspecialchars($product['category']); ?></p>
            <p class="price">€<?php echo number_format((float)$product['price'], 0); ?></p>
            <p>Available quantity: <?php echo (int)$product['quantity']; ?></p>

            <?php if (is_logged_in()): ?>
                <?php if ((int)$product['quantity'] > 0): ?>
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                        <label>Qty:</label>
                        <input type="number" name="qty" value="1" min="1" max="<?php echo (int)$product['quantity']; ?>">
                        <button type="submit">Add to cart</button>
                    </form>
                <?php else: ?>
                    <p class="error-msg">Out of stock</p>
                <?php endif; ?>
            <?php else: ?>
                <a class="back-btn" href="login.php">Login to buy</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</main>
</body>
</html>
