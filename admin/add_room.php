<?php
session_start(); include("../includes/db.php");
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
$message="";
if(isset($_POST['add'])) {
 $type=trim($_POST['type']??''); $price=(float)($_POST['price']??0);
 $desc=trim($_POST['desc']??''); $image=trim($_POST['image']??'');
 $stmt=$conn->prepare("INSERT INTO rooms(room_type,price,description,image,status) VALUES(?,?,?,?, 'available')");
 $stmt->bind_param("sdss",$type,$price,$desc,$image);
 $message=$stmt->execute()?"Room Added Successfully!":"Error adding room.";
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Rooms</title><link rel="stylesheet" href="../css/admin.css"></head><body>
<div class="admin-header"><h2>Add New Room</h2></div><div class="admin-container"><div class="admin-card">
<?php if($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form method="POST">Room Type:<input type="text" name="type" required>Price:<input type="number" name="price" required>
Description:<textarea name="desc"></textarea>Image Name:<input type="text" name="image">
<button name="add">Add Room</button></form><a href="dashboard.php" class="admin-btn">Dashboard</a></div></div></body></html>
