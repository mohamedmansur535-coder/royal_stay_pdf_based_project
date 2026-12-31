<?php
session_start();
include("includes/db.php");
$error = ""; $success = "";
if(isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Enter a valid email and a password with at least 6 characters.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email); $check->execute();
        if($check->get_result()->num_rows > 0) $error = "Email already exists!";
        else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $hashed);
            if($stmt->execute()) $success = "Registration Successful! You can now login.";
            else $error = "Registration could not be completed.";
        }
    }
}
include("includes/header.php");
?>
<div class="auth-body"><div class="auth-card">
<h2>Create Account</h2>
<?php if($error): ?><div class="auth-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if($success): ?><div class="auth-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<form method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>
<input type="password" name="password" placeholder="Password" minlength="6" required>
<button name="register">Register</button>
</form></div></div>
<?php include("includes/footer.php"); ?>
