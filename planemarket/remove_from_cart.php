<?php
session_start();
require_once __DIR__ . '/auth.php';
require_login();

$productId = (int)($_POST['product_id'] ?? 0);
unset($_SESSION['cart'][$productId]);

header('Location: cart.php');
exit;
?>
