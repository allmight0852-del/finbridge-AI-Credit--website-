<?php include 'config.php'; session_start(); ?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2 style="text-align:center">Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
$email=$_POST['email'];
$pass=$_POST['password'];
$result=$conn->query("SELECT * FROM users WHERE email='$email'");
if($result->num_rows>0){
$row=$result->fetch_assoc();
if(password_verify($pass,$row['password'])){
$_SESSION['user']=$row['name'];
header("Location: dashboard.php");
}
}
echo "<p style='text-align:center'>Invalid Credentials</p>";
}
?>
</body>
</html>