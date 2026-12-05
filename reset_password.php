<?php

session_start();

if(!isset($_SESSION["reset_user_id"])){

    header("Location: forgot_password.php");
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Reset Password | StudyIQ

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

<i class="fas fa-lock"></i>

</div>

<h1>

Reset Password

</h1>

<p>

Create a new password for your account.

</p>

</div>

<?php

if(isset($_SESSION["error"])){

echo '<div class="error-message">'.
htmlspecialchars($_SESSION["error"]).
'</div>';

unset($_SESSION["error"]);

}

?>

<form

action="php/reset_password.php"

method="POST">

<label>

New Password

</label>

<div class="input-box password-box">

<i class="fas fa-lock"></i>

<input

type="password"

id="newPassword"

name="password"

placeholder="Enter New Password"

minlength="8"

required>

<button

type="button"

class="eye"

onclick="togglePassword('newPassword')">

<i class="fas fa-eye"></i>

</button>

</div>

<label>

Confirm Password

</label>

<div class="input-box password-box">

<i class="fas fa-lock"></i>

<input

type="password"

id="confirmPassword"

name="confirm_password"

placeholder="Confirm New Password"

minlength="8"

required>

<button

type="button"

class="eye"

onclick="togglePassword('confirmPassword')">

<i class="fas fa-eye"></i>

</button>

</div>

<p class="password-note">

Password must contain at least 8 characters.

</p>

<button

type="submit"

class="btn">

<i class="fas fa-save"></i>

&nbsp;

Reset Password

</button>

</form>

</div>

</div>

<script>

function togglePassword(id){

    const input=document.getElementById(id);

    const icon=input.parentElement.querySelector(".eye i");

    if(input.type==="password"){

        input.type="text";

        icon.classList.remove("fa-eye");

        icon.classList.add("fa-eye-slash");

    }else{

        input.type="password";

        icon.classList.remove("fa-eye-slash");

        icon.classList.add("fa-eye");

    }

}

</script>

</body>

</html>