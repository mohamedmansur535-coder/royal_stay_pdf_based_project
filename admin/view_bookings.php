<?php
session_start(); include("../includes/db.php");
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
$sql="SELECT bookings.*, users.name, rooms.room_type FROM bookings JOIN users ON bookings.user_id=users.id JOIN rooms ON bookings.room_id=rooms.id ORDER BY bookings.id DESC";
$result=$conn->query($sql);
?>
<!doctype html><html><head><meta charset="utf-8"><title>All Bookings</title><link rel="stylesheet" href="../css/admin.css"></head><body>
<div class="admin-header"><h2>All Bookings</h2></div><div class="admin-container"><div class="admin-card"><table>
<tr><th>User</th><th>Room</th><th>Check-In</th><th>Check-Out</th><th>Status</th><th>Action</th></tr>
<?php while($row=$result->fetch_assoc()): ?><tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= htmlspecialchars($row['room_type']) ?></td><td><?= htmlspecialchars($row['check_in']) ?></td><td><?= htmlspecialchars($row['check_out']) ?></td><td><?= htmlspecialchars($row['booking_status']) ?></td><td>
<?php if($row['booking_status']==='pending'): ?><a class="admin-btn" href="update_booking.php?id=<?= (int)$row['id'] ?>&status=accepted">Accept</a> <a class="admin-btn admin-danger" href="update_booking.php?id=<?= (int)$row['id'] ?>&status=rejected">Reject</a><?php endif; ?></td></tr><?php endwhile; ?></table>
<a href="dashboard.php" class="admin-btn">Dashboard</a></div></div></body></html>
