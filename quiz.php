<?php
session_start();
include "config.php";

// Check connection
if(!isset($conn)){
    die("Database connection error. Check config.php");
}

// Check login
if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

// Get topic
if(!isset($_GET['topic'])){
    die("No topic selected.");
}

$topic = $_GET['topic'];

// Fetch questions
$result = $conn->query("SELECT * FROM questions WHERE topic='$topic'");

if($result->num_rows == 0){
    die("No questions found.");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz</title>

<style>

body{
    font-family: Arial;
    background: #f4f4f4;
}

.quiz-wrapper{
    width: 60%;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
}

.quiz-header{
    text-align: center;
}

.logo{
    width: 80px;
}

.question-card{
    margin-top: 20px;
}

.option-btn{
    display: block;
    margin: 10px 0;
    padding: 10px;
    background: #eee;
    border-radius: 5px;
    cursor: pointer;
}

.option-btn:hover{
    background: #ddd;
}

.navigation-buttons{
    margin-top: 20px;
    text-align: center;
}

.navigation-buttons button{
    padding: 10px 20px;
    margin: 5px;
    border: none;
    background: #007bff;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

.navigation-buttons button:hover{
    background: #0056b3;
}

.submit-btn{
    padding: 12px 25px;
    background: green;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.submit-area{
    text-align: center;
    margin-top: 20px;
}

</style>

</head>

<body>

<div class="quiz-wrapper">

<div class="quiz-header">
    <h2>Online Quiz Examination</h2>
    <h3><?php echo $topic; ?> Quiz</h3>
    <h3 id="timer">Time Left: 03:00</h3>
</div>

<form action="submit_quiz.php" method="POST" id="quizForm">

<div id="questions-container">

<?php
$qno = 1;
$result = $conn->query("SELECT * FROM questions WHERE topic='$topic'");

while($row = $result->fetch_assoc()){
?>

<div class="question-card" id="q<?php echo $qno; ?>" style="<?php echo ($qno==1)?'display:block':'display:none'; ?>">

<h3>
Q<?php echo $qno; ?>. <?php echo $row['question']; ?>
</h3>

<label class="option-btn">
<input type="radio" name="ans[<?php echo $row['id']; ?>]" value="1">
<?php echo htmlspecialchars($row['option1']); ?>
</label>

<label class="option-btn">
<input type="radio" name="ans[<?php echo $row['id']; ?>]" value="2">
<?php echo htmlspecialchars($row['option2']); ?>
</label>

<label class="option-btn">
<input type="radio" name="ans[<?php echo $row['id']; ?>]" value="3">
<?php echo htmlspecialchars($row['option3']); ?>
</label>

<label class="option-btn">
<input type="radio" name="ans[<?php echo $row['id']; ?>]" value="4">
<?php echo htmlspecialchars($row['option4']); ?>
</label>

</div>

<?php
$qno++;
}
?>

</div>

<div class="navigation-buttons">
    <button type="button" onclick="prevQuestion()">⬅ Previous</button>
    <button type="button" onclick="nextQuestion()">Next ➡</button>
</div>

<div class="submit-area">
<button type="submit" class="submit-btn">Submit Quiz ✅</button>
</div>

</form>

</div>

<!-- TIMER SCRIPT -->
<script>

let time = 180;

let timer = setInterval(function(){

let minutes = Math.floor(time / 60);
let seconds = time % 60;

if(seconds < 10){
seconds = "0" + seconds;
}

document.getElementById("timer").innerHTML =
"Time Left: " + minutes + ":" + seconds;

time--;

if(time < 0){
clearInterval(timer);
alert("Time is up! Quiz will be submitted.");
document.getElementById("quizForm").submit();
}

},1000);

</script>

<!-- QUESTION NAVIGATION SCRIPT -->
<script>

let currentQ = 1;
let totalQ = document.querySelectorAll(".question-card").length;

function showQuestion(q){
    let questions = document.querySelectorAll(".question-card");

    questions.forEach((question,index)=>{
        question.style.display = (index + 1 === q) ? "block" : "none";
    });
}

function nextQuestion(){
    if(currentQ < totalQ){
        currentQ++;
        showQuestion(currentQ);
    }
}

function prevQuestion(){
    if(currentQ > 1){
        currentQ--;
        showQuestion(currentQ);
    }
}

// Initialize
showQuestion(currentQ);

</script>

</body>
</html>