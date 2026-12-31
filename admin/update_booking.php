<?php
session_start(); include("../includes/db.php");
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
$id=(int)($_GET['id']??0); $status=$_GET['status']??'';
if(in_array($status,['accepted','rejected'],true)) { $stmt=$conn->prepare("UPDATE bookings SET booking_status=? WHERE id=?"); $stmt->bind_param("si",$status,$id); $stmt->execute(); }
header("Location: view_bookings.php"); exit();
