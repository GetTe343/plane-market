<?php
// header.php
// Common navigation menu. The Cart link appears only after login, as required.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
?>
<header class="main-header">
    <div class="header-content">
        <h2>✈️ Plane Market</h2>
        <nav>
            <a href="index.php">Home</a>
            <?php if (is_logged_in()): ?>
                <a href="cart.php">Cart</a>
                <?php if (is_admin()): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
