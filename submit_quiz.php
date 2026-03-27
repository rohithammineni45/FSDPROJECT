<?php
include "config.php";

$answers=$_POST['ans'];
$score=0;
$total=0;

foreach($answers as $qid=>$ans){

$res=$conn->query("SELECT correct_option FROM questions WHERE id=$qid");
$row=$res->fetch_assoc();

$total++;

if($ans==$row['correct_option'])
$score++;
}

$user=$_SESSION['user']['id'];

$conn->query("INSERT INTO results(user_id,score,total)
VALUES('$user','$score','$total')");

$_SESSION['score']=$score;
$_SESSION['total']=$total;

header("Location:result.php");
?>