<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2 style="text-align:center">Welcome <?php echo $_SESSION['user']; ?></h2>
<p style="text-align:center">Investor & MSME Dashboard (Prototype)</p>
<div style="text-align:center">
<a href="index.html">Home</a>
</div>
</body>
</html>