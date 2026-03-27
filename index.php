<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<img src="images/quiz_logo.png" class="logo">

<h2>Quiz Login</h2>

<form action="login_process.php" method="POST">

<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<button class="btn">Login</button>

</form>

<p>Don't have account?
<a href="register.php">Register</a></p>

</div>

</body>
</html>