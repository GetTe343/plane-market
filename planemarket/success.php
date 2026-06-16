<?php
session_start();
require_once __DIR__ . '/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Confirmed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="success-page">
    <h1>✅ Purchase Successful!</h1>
    <p>Your order is confirmed. The product quantities in the database were updated.</p>
    <a href="index.php" class="back-btn">Back to shop</a>
</div>
</body>
</html>
