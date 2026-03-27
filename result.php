<?php
include "config.php";

$score = $_SESSION['score'];
$total = $_SESSION['total'];

/* Prevent division by zero */
if($total > 0){
    $percent = ($score / $total) * 100;
}else{
    $percent = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="result-box">

<h2>Quiz Result</h2>

<h3>Your Score</h3>

<p><?php echo $score; ?> / <?php echo $total; ?></p>

<h3>Percentage</h3>

<p><?php echo round($percent); ?>%</p>

<br>

<a href="send_certificate.php">
<button class="btn">Send Certificate</button>
</a>

</div>

</body>
</html>