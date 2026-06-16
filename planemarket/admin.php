<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_admin();

$message = '';
$editProduct = null;

// CREATE: add a new product.
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];

    $stmt = $conn->prepare('INSERT INTO products (name, category, price, quantity) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssdi', $name, $category, $price, $quantity);
    $stmt->execute();
    $message = 'Product added successfully.';
}

// UPDATE: edit an existing product.
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];

    $stmt = $conn->prepare('UPDATE products SET name = ?, category = ?, price = ?, quantity = ? WHERE id = ?');
    $stmt->bind_param('ssdii', $name, $category, $price, $quantity, $id);
    $stmt->execute();
    $message = 'Product updated successfully.';
}

// DELETE: remove a product.
if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $message = 'Product deleted successfully.';
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $editProduct = $stmt->get_result()->fetch_assoc();
}

$products = $conn->query('SELECT * FROM products ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<h1>Admin Management Page</h1>
<p class="welcome">Only admin users can access this page.</p>
<?php if ($message): ?><p class="success-msg"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>

<form method="POST" class="form-box">
    <h2><?php echo $editProduct ? 'Edit Product' : 'Add New Product'; ?></h2>
    <?php if ($editProduct): ?>
        <input type="hidden" name="id" value="<?php echo (int)$editProduct['id']; ?>">
    <?php endif; ?>
    <label>Name</label>
    <input type="text" name="name" required value="<?php echo htmlspecialchars($editProduct['name'] ?? ''); ?>">
    <label>Category</label>
    <input type="text" name="category" required value="<?php echo htmlspecialchars($editProduct['category'] ?? ''); ?>">
    <label>Price</label>
    <input type="number" name="price" step="0.01" min="0" required value="<?php echo htmlspecialchars($editProduct['price'] ?? ''); ?>">
    <label>Quantity</label>
    <input type="number" name="quantity" min="0" required value="<?php echo htmlspecialchars($editProduct['quantity'] ?? ''); ?>">
    <?php if ($editProduct): ?>
        <button type="submit" name="update">Update Product</button>
        <a class="back-btn" href="admin.php">Cancel</a>
    <?php else: ?>
        <button type="submit" name="add">Add Product</button>
    <?php endif; ?>
</form>

<table class="cart-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Actions</th>
    </tr>
    <?php while ($product = $products->fetch_assoc()): ?>
        <tr>
            <td><?php echo (int)$product['id']; ?></td>
            <td><?php echo htmlspecialchars($product['name']); ?></td>
            <td><?php echo htmlspecialchars($product['category']); ?></td>
            <td>€<?php echo number_format((float)$product['price'], 0); ?></td>
            <td><?php echo (int)$product['quantity']; ?></td>
            <td>
                <a class="small-link" href="admin.php?edit=<?php echo (int)$product['id']; ?>">Edit</a>
                <form method="POST" class="inline-form" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>">
                    <button type="submit" name="delete" class="danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
