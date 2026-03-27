<?php
include "config.php";

$name = $_SESSION['user']['name'];
$score = $_SESSION['score'];
$total = $_SESSION['total'];
?>

<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet" href="css/style.css">

<!-- HTML2PDF LIBRARY -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>

/* hide button during PDF */
.no-print{
margin-top:20px;
}

</style>

</head>

<body>

<div class="certificate" id="certificate">

<img src="images/college_logo.png" class="cert-logo">

<h1 class="cert-title">CERTIFICATE OF ACHIEVEMENT</h1>

<p>This certifies that</p>

<h2 class="cert-name"><?php echo $name; ?></h2>

<p>has successfully completed the Quiz Examination</p>

<h3>Score: <?php echo "$score / $total"; ?></h3>

<p>Issued on: <?php echo date("d M Y"); ?></p>

<img src="images/signature.png" class="signature">

<p>Authorized Signature</p>

<button onclick="downloadCertificate()" class="btn no-print">
Download Certificate
</button>

</div>


<script>

function downloadCertificate(){

    const element = document.getElementById("certificate");

    const button = document.querySelector(".no-print");

    button.style.display="none";

    const opt = {
      margin:0,
      filename:'Quiz_Certificate.pdf',
      image:{ type:'jpeg', quality:1 },
      html2canvas:{ scale:2 },
      jsPDF:{ unit:'mm', format:'a4', orientation:'landscape'}
    };

    html2pdf().set(opt).from(element).save().then(function(){
        button.style.display="block";
    });

}

</script>

</body>
</html>