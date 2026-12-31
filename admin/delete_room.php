<?php
session_start(); include("../includes/db.php");
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
$id=(int)($_GET['id']??0); $stmt=$conn->prepare("DELETE FROM rooms WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute();
header("Location: view_rooms.php"); exit();
