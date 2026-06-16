<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_login();

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$message = '';
$grandTotal = 0;
foreach ($cart as $item) {
    $grandTotal += (float)$item['price'] * (int)$item['qty'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn->begin_transaction();

    try {
        // Requirement: product quantities change after a user purchase.
        foreach ($cart as $id => $item) {
            $qty = (int)$item['qty'];
            $productId = (int)$id;
            $stmt = $conn->prepare('UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ?');
            $stmt->bind_param('iii', $qty, $productId, $qty);
            $stmt->execute();

            if ($stmt->affected_rows === 0) {
                throw new Exception('Not enough stock for ' . $item['name']);
            }
        }

        $conn->commit();
        $_SESSION['cart'] = [];
        header('Location: success.php');
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $message = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<h1>Checkout</h1>
<div class="summary-box">
    <h2>Order Summary</h2>
    <?php foreach ($cart as $item): ?>
        <p><?php echo htmlspecialchars($item['name']); ?> x <?php echo (int)$item['qty']; ?></p>
    <?php endforeach; ?>
    <div class="total-box">Grand Total: €<?php echo number_format($grandTotal, 0); ?></div>
    <?php if ($message): ?><p class="error-msg"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
    <form method="POST">
        <button type="submit">Confirm Purchase</button>
    </form>
</div>
</body>
</html>
