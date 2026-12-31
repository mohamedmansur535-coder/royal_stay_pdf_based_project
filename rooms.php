<?php
session_start(); include("includes/header.php"); include("includes/db.php");
$sql = "SELECT * FROM rooms WHERE status='available'"; $result = $conn->query($sql);
?>
<div class="container"><h2>Available Rooms</h2>
<?php if($result && $result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
<div class="room-card">
<?php if(!empty($row['image'])): ?><img src="images/<?= htmlspecialchars($row['image']) ?>" alt="Room" width="200"><?php endif; ?>
<h3><?= htmlspecialchars($row['room_type']) ?></h3>
<p>Price: ₹<?= htmlspecialchars($row['price']) ?> per night</p>
<p><?= htmlspecialchars($row['description'] ?? '') ?></p>
<a href="booking.php?room_id=<?= (int)$row['id'] ?>"><button>Book Now</button></a>
</div>
<?php endwhile; else: ?><p>No rooms available.</p><?php endif; ?>
</div>
<?php include("includes/footer.php"); ?>
