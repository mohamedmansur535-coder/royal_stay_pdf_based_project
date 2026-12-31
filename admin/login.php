<?php
session_start(); include("../includes/db.php"); $error="";
if(isset($_POST['login'])) {
  $username=trim($_POST['username']??''); $password=$_POST['password']??'';
  $stmt=$conn->prepare("SELECT id,username,password FROM admins WHERE username=?");
  $stmt->bind_param("s",$username); $stmt->execute(); $admin=$stmt->get_result()->fetch_assoc();
  if($admin && password_verify($password,$admin['password'])) {
    session_regenerate_id(true); $_SESSION['admin_id']=$admin['id'];
    header("Location: dashboard.php"); exit();
  } else $error="Invalid username or password!";
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="../css/admin.css"></head><body>
<div class="admin-container"><div class="admin-card"><h2>Admin Login</h2>
<?php if($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="POST"><input name="username" placeholder="Username" required><input type="password" name="password" placeholder="Password" required><button name="login">Login</button></form></div></div>
</body></html>
