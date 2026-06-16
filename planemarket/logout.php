<?php
session_start();
// Destroy session when user logs out.
session_destroy();
header('Location: login.php');
exit;
?>
