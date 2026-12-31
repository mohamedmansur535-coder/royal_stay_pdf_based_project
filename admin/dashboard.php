<?php
session_start(); if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Dashboard</title><link rel="stylesheet" href="../css/admin.css"></head><body>
<div class="admin-header"><h2>Royal Stay Hotel - Admin Dashboard</h2></div>
<div class="admin-container"><div class="admin-card">
<a class="admin-btn" href="add_room.php">Add Rooms</a>
<a class="admin-btn" href="view_rooms.php">View Rooms</a>
<a class="admin-btn" href="view_users.php">View Users</a>
<a class="admin-btn" href="view_bookings.php">View Bookings</a>
<a class="admin-btn admin-danger" href="logout.php">Logout</a>
</div></div></body></html>
