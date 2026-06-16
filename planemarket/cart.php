<?php
session_start();
require_once __DIR__ . '/auth.php';
require_login();

$cart = $_SESSION['cart'] ?? [];
$grandTotal = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>

<h1>Your Shopping Cart</h1>
<p class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

<?php if (empty($cart)): ?>
    <div class="empty-cart">
        <p>Your cart is empty.</p>
        <a href="index.php" class="back-btn">Back to shop</a>
    </div>
<?php else: ?>
    <table class="cart-table">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php foreach ($cart as $id => $item): ?>
            <?php $lineTotal = (float)$item['price'] * (int)$item['qty']; $grandTotal += $lineTotal; ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>€<?php echo number_format((float)$item['price'], 0); ?></td>
                <td>
                    <form action="update_cart.php" method="POST" class="inline-form">
                        <input type="hidden" name="product_id" value="<?php echo (int)$id; ?>">
                        <input type="number" name="qty" value="<?php echo (int)$item['qty']; ?>" min="0">
                        <button type="submit">Update</button>
                    </form>
                </td>
                <td>€<?php echo number_format($lineTotal, 0); ?></td>
                <td>
                    <form action="remove_from_cart.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo (int)$id; ?>">
                        <button type="submit" class="danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="total-box">Grand Total: €<?php echo number_format($grandTotal, 0); ?></div>
    <div class="center">
        <a class="back-btn" href="index.php">Continue shopping</a>
        <a class="back-btn" href="checkout.php">Checkout</a>
    </div>
<?php endif; ?>
</body>
</html>
