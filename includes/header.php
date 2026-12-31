<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Stay Hotel</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <div class="brand">ROYAL STAY <span>HOTEL</span></div>
  <nav>
    <a href="index.php">Home</a>
    <a href="rooms.php">Rooms</a>
    <?php if(isset($_SESSION['user_id'])): ?>
      <span>Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
    <a href="admin/login.php">Admin</a>
  </nav>
</header>
