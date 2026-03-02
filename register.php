<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2 style="text-align:center">Signup</h2>
<form method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="register">Register</button>
</form>

<?php
if(isset($_POST['register'])){
$name=$_POST['name'];
$email=$_POST['email'];
$pass=password_hash($_POST['password'], PASSWORD_DEFAULT);
$sql="INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')";
$conn->query($sql);
echo "<p style='text-align:center'>Registered Successfully</p>";
}
?>
</body>
</html>