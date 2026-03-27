<?php include "config.php";

if(!isset($_SESSION['user']))
header("Location:index.php");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="dashboard">

<img src="images/quiz_logo.png" class="logo">

<h2>Select Quiz Topic</h2>

<div class="topics">

<a href="quiz.php?topic=Java" class="topic-btn">Java</a>

<a href="quiz.php?topic=HTML" class="topic-btn">HTML</a>

<a href="quiz.php?topic=Database" class="topic-btn">Database</a>

<a href="quiz.php?topic=Python" class="topic-btn">Python</a>

</div>

</div>

</body>
</html>