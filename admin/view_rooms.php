<?php
session_start(); include("../includes/db.php");
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
$result=$conn->query("SELECT * FROM rooms");
?>
<!doctype html><html><head><meta charset="utf-8"><title>All Rooms</title><link rel="stylesheet" href="../css/admin.css"></head><body>
<div class="admin-container"><div class="admin-card"><h2>All Rooms</h2>
<?php while($row=$result->fetch_assoc()): ?><p><?= htmlspecialchars($row['room_type']) ?> - ₹<?= htmlspecialchars($row['price']) ?> <a href="delete_room.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Delete this room?')">Delete</a></p><?php endwhile; ?>
<a href="dashboard.php" class="admin-btn">Dashboard</a></div></div></body></html>
