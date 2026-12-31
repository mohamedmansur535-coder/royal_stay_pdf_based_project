<?php
session_start(); include("includes/db.php");
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$message = "";
$room_id = (int)($_GET['room_id'] ?? $_POST['room_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id=? AND status='available'");
$stmt->bind_param("i",$room_id); $stmt->execute(); $room = $stmt->get_result()->fetch_assoc();
if(!$room) die("Room not found or unavailable. <a href='rooms.php'>Back to rooms</a>");
if(isset($_POST['book'])) {
  $check_in=$_POST['check_in']??''; $check_out=$_POST['check_out']??'';
  if($check_in && $check_out && $check_out>$check_in && $check_in>=date('Y-m-d')) {
    $user_id=(int)$_SESSION['user_id'];
    $ins=$conn->prepare("INSERT INTO bookings(user_id,room_id,check_in,check_out,booking_status) VALUES(?,?,?,?,'pending')");
    $ins->bind_param("iiss",$user_id,$room_id,$check_in,$check_out);
    if($ins->execute()) $message="Booking request submitted successfully!";
    else $message="Unable to submit booking.";
  } else $message="Please select valid check-in and check-out dates.";
}
include("includes/header.php");
?>
<div class="container"><h2>Book Room</h2>
<?php if($message): ?><p class="notice"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<div class="room-card"><h3><?= htmlspecialchars($room['room_type']) ?></h3><p>Price: ₹<?= htmlspecialchars($room['price']) ?> per night</p>
<form method="POST"><input type="hidden" name="room_id" value="<?= $room_id ?>">
<label>Check-In <input type="date" name="check_in" min="<?= date('Y-m-d') ?>" required></label>
<label>Check-Out <input type="date" name="check_out" min="<?= date('Y-m-d',strtotime('+1 day')) ?>" required></label>
<button name="book">Confirm Booking</button></form></div></div>
<?php include("includes/footer.php"); ?>
