<?php
session_start();
include("includes/db.php");
$error = "";
if(isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT id,name,password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: index.php"); exit();
        } else $error = "Invalid Password!";
    } else $error = "Email not found!";
}
include("includes/header.php");
?>
<div class="auth-body"><div class="auth-card">
<h2>User Login</h2>
<?php if($error): ?><div class="auth-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form></div></div>
<?php include("includes/footer.php"); ?>
