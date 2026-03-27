<?php
session_start();

/* ✅ FIXED PATH (IMPORTANT) */
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';
require __DIR__ . '/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ✅ CHECK IF FILE EXISTS (DEBUG SAFETY) */
if(!file_exists(__DIR__ . '/PHPMailer/src/PHPMailer.php')){
    die("PHPMailer not found! Check folder path.");
}

/* ✅ USER DATA (Make sure these are set in session) */
$name  = $_SESSION['user'] ?? 'Student';
$email = $_SESSION['email'] ?? 'test@gmail.com';
$score = 0;

if(isset($_SESSION['score'])){
    if(is_array($_SESSION['score'])){
        $score = count($_SESSION['score']);  // number of answers
    } else {
        $score = $_SESSION['score']; // already numeric
    }
}

/* ✅ CREATE CERTIFICATE CONTENT */
$certificate = "
<html>
<head>
<style>
body {
    text-align:center;
    font-family:Arial;
    border:5px solid gold;
    padding:40px;
}
h1 { color:green; }
</style>
</head>
<body>

<h1>Certificate of Completion</h1>
<p>This is to certify that</p>

<h2>$name</h2>

<p>has successfully completed the quiz.</p>

<h3>Score: $score</h3>

<p>Date: ".date('d-m-Y')."</p>

</body>
</html>
";

/* ✅ SAVE CERTIFICATE FILE */
$fileName = "certificate_" . time() . ".html";
$filePath = __DIR__ . "/" . $fileName;

file_put_contents($filePath, $certificate);

/* ✅ SEND EMAIL */
$mail = new PHPMailer(true);

try {

    // SMTP SETTINGS
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    $mail->Username   = 'rohithammineni5@gmail.com';   // your real Gmail
$mail->Password   = 'zdzp nyif nake gccj';     // 16-digit app password     // 🔴 CHANGE THIS (App Password)

    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // EMAIL DETAILS
    $mail->setFrom($mail->Username, 'Quiz System');
    $mail->addAddress($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'Your Quiz Certificate 🎓';
    $mail->Body    = $certificate;

    // ATTACH CERTIFICATE
    $mail->addAttachment($filePath);

    $mail->send();

    // DELETE FILE AFTER SENDING (optional)
    unlink($filePath);

    echo "<script>
        alert('✅ Certificate sent to your email successfully!');
        window.location='dashboard.php';
    </script>";

} catch (Exception $e) {

    echo "❌ Mail Error: " . $mail->ErrorInfo;

}
?>