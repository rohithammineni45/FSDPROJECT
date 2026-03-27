<?php include "config.php";

if(!isset($_SESSION['user'])) header("Location:index.php");

$user=$_SESSION['user'];
?>

<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container dashboard">

<img src="images/college_logo.png" class="logo">

<h2>Welcome <?php echo $user['name']; ?></h2>

<br><br>

<a href="topics.php">
<button class="btn">Start Quiz</button>
</a>

<br><br>

<a href="leaderboard.php">
<button class="btn">Leaderboard</button>
</a>

<br><br>

<a href="logout.php">
<button class="btn">Logout</button>
</a>

</div>

</body>
</html>