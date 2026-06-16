<?php
session_start();
require_once __DIR__ . '/auth.php';
require_login();

$productId = (int)($_POST['product_id'] ?? 0);
$qty = (int)($_POST['qty'] ?? 1);

if (isset($_SESSION['cart'][$productId])) {
    if ($qty > 0) {
        $_SESSION['cart'][$productId]['qty'] = $qty;
    } else {
        unset($_SESSION['cart'][$productId]);
    }
}

header('Location: cart.php');
exit;
?>
