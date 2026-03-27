<?php
include "config.php";

$email=$_POST['email'];
$password=$_POST['password'];

$res=$conn->query("SELECT * FROM users WHERE email='$email'");
$user=$res->fetch_assoc();

if($user && password_verify($password,$user['password'])){
    $_SESSION['user']=$user;
    header("Location:dashboard.php");
}else{
    echo "Invalid Login";
}
?>