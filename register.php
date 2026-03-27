<?php include "config.php";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$gender=$_POST['gender'];
$dept=$_POST['department'];

$conn->query("INSERT INTO users(name,email,password,gender,department)
VALUES('$name','$email','$password','$gender','$dept')");

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h2>Register</h2>

<form method="POST">

<input name="name" placeholder="Name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>

<select name="gender">
<option>Male</option>
<option>Female</option>
</select>

<input name="department" placeholder="Department">

<button name="register" class="btn">Register</button>

</form>

</div>
</body>
</html>