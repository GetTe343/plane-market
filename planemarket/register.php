<?php
session_start();
require_once __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username !== '' && $password !== '') {
        // New users are customers by default.
        $role = 'customer';
        $stmt = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $username, $password, $role);
        if ($stmt->execute()) {
            $message = 'Account created. You can login now.';
        } else {
            $message = 'This username already exists.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Plane Market</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<h1>Create Account</h1>
<form method="POST" class="form-box">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Register</button>
    <?php if ($message): ?>
        <p class="success-msg"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
</form>
</body>
</html>
