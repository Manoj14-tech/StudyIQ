<?php

session_start();

if(!isset($_SESSION["reset_email"])){

    header("Location: forgot_password.php");
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Verify OTP | StudyIQ

</title>

<link
rel="stylesheet"
href="css/style.css">

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="login-container">

<div class="login-card">

<div class="logo">

<div class="logo-icon">

<i class="fas fa-shield-halved"></i>

</div>

<h1>

Verify OTP

</h1>

<p>

Enter the 6-digit OTP sent to your email.

</p>

</div>

<?php

if(isset($_SESSION["success"])){

echo '<div class="success-message">'
.htmlspecialchars($_SESSION["success"]).
'</div>';

unset($_SESSION["success"]);

}

if(isset($_SESSION["error"])){

echo '<div class="error-message">'
.htmlspecialchars($_SESSION["error"]).
'</div>';

unset($_SESSION["error"]);

}

?>

<form

action="php/verify_otp.php"

method="POST">

<label>

Enter OTP

</label>

<div class="input-box">

<i class="fas fa-key"></i>

<input

type="text"

name="otp"

maxlength="6"

pattern="[0-9]{6}"

placeholder="Enter 6-digit OTP"

required>

</div>

<button

type="submit"

class="btn">

<i class="fas fa-check-circle"></i>

&nbsp;

Verify OTP

</button>

<p class="switch-form">

<a href="forgot_password.php">

← Back

</a>

</p>

</form>

</div>

</div>

</body>

</html>