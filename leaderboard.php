<?php
include "config.php";

$result = $conn->query("
SELECT users.name, results.score, results.total 
FROM results 
JOIN users ON users.id = results.user_id
ORDER BY results.score DESC
LIMIT 10
");
?>

<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="dashboard">

<h2>🏆 Top Quiz Scores</h2>

<table style="width:100%;margin-top:20px;color:white">

<tr>
<th>Rank</th>
<th>Name</th>
<th>Score</th>
</tr>

<?php
$rank=1;
while($row=$result->fetch_assoc()){
?>

<tr>
<td><?php echo $rank++; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['score']."/".$row['total']; ?></td>
</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php">
<button class="btn">Back</button>
</a>

</div>

</body>
</html>