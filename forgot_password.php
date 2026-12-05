<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Forgot Password | StudyIQ</title>

<link rel="stylesheet" href="css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="login-container">

<div class="login-card">

<div class="logo">

<div class="logo-icon">

<i class="fas fa-key"></i>

</div>

<h1>

Forgot Password

</h1>

<p>

Reset your StudyIQ password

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
action="php/forgot_password.php"
method="POST">

<label>

Email Address

</label>

<div class="input-box">

<i class="fas fa-envelope"></i>

<input
type="email"
name="email"
placeholder="Enter your registered email"
required>

</div>

<button
type="submit"
class="btn">

<i class="fas fa-paper-plane"></i>

&nbsp;

Send OTP

</button>

<p class="switch-form">

Remember your password?

<a href="index.php">

Login

</a>

</p>

</form>

</div>

</div>

</body>

</html>