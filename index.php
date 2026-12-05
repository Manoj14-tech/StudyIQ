<?php
session_start();

if(isset($_SESSION["user_id"])){
    header("Location: quiz.php");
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

<title>StudyIQ | AI Quiz Generator</title>

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link
rel="stylesheet"
href="css/style.css">

</head>

<body>

<div class="container">

<div class="card">

<!-- ===========================
Logo
=========================== -->

<div class="logo-box">

<div class="logo-icon">

<i class="fas fa-brain"></i>

</div>

<h1>StudyIQ</h1>

<p>AI Powered Quiz Generator</p>

</div>

<!-- ===========================
Heading
=========================== -->

<div class="heading">

<h2>Welcome Back</h2>

<p>Login to continue learning.</p>

</div>

<!-- ===========================
Messages
=========================== -->

<?php if(isset($_SESSION["success"])): ?>

<div class="success-message">

<?= htmlspecialchars($_SESSION["success"]); ?>

</div>

<?php unset($_SESSION["success"]); endif; ?>


<?php if(isset($_SESSION["error"])): ?>

<div class="error-message">

<?= htmlspecialchars($_SESSION["error"]); ?>

</div>

<?php unset($_SESSION["error"]); endif; ?>


<!-- ===========================
Tabs
=========================== -->

<div class="tabs">

<button
id="loginBtn"
class="active"
type="button"
onclick="showLogin()">

Login

</button>

<button
id="registerBtn"
type="button"
onclick="showRegister()">

Register

</button>

</div>


<!-- ===========================
LOGIN FORM
=========================== -->

<div id="loginForm">

<form
action="php/login.php"
method="POST"
autocomplete="on">

<div class="form-group">

<label>Email Address</label>

<div class="input-group">

<i class="fas fa-envelope"></i>

<input

type="email"

name="email"

placeholder="Enter your email"

autocomplete="email"

required>

</div>

</div>


<div class="form-group">

<label>Password</label>

<div class="input-group password-group">

<i class="fas fa-lock"></i>

<input

type="password"

id="loginPassword"

name="password"

placeholder="Enter your password"

autocomplete="current-password"

required>

<button

type="button"

class="toggle-password"

onclick="togglePassword('loginPassword')">

<i class="fas fa-eye"></i>

</button>

</div>

</div>


<div class="options">

<label class="remember">

<input

type="checkbox"

name="remember">

Remember Me

</label>

<a href="forgot_password.php">

Forgot Password?

</a>

</div>


<button

type="submit"

class="login-btn">

<i class="fas fa-right-to-bracket"></i>

<span>Login</span>

</button>


<div class="switch-text">

Don't have an account?

<a
href="#"
onclick="showRegister();return false;">

Create One

</a>

</div>

</form>

</div>

<!-- ==========================================
REGISTER FORM
========================================== -->

<div id="registerForm" style="display:none;">

<form
action="php/register.php"
method="POST"
autocomplete="off">

<h3 class="register-title">

Create Account

</h3>

<p class="register-subtitle">

Join StudyIQ and start learning smarter.

</p>


<div class="form-group">

<label>First Name</label>

<div class="input-group">

<i class="fas fa-user"></i>

<input

type="text"

name="first_name"

placeholder="Enter first name"

maxlength="50"

required>

</div>

</div>


<div class="form-group">

<label>Last Name</label>

<div class="input-group">

<i class="fas fa-user"></i>

<input

type="text"

name="last_name"

placeholder="Enter last name"

maxlength="50"

required>

</div>

</div>


<div class="form-group">

<label>Email Address</label>

<div class="input-group">

<i class="fas fa-envelope"></i>

<input

type="email"

name="email"

placeholder="Enter email address"

autocomplete="off"

required>

</div>

</div>


<div class="form-group">

<label>Password</label>

<div class="input-group password-group">

<i class="fas fa-lock"></i>

<input

type="password"

id="registerPassword"

name="password"

placeholder="Create password"

autocomplete="new-password"

required>

<button

type="button"

class="toggle-password"

onclick="togglePassword('registerPassword')">

<i class="fas fa-eye"></i>

</button>

</div>

</div>


<div class="strength">

<div class="strength-bar"></div>

</div>

<p id="strengthText">

Password Strength

</p>


<div class="form-group">

<label>Confirm Password</label>

<div class="input-group password-group">

<i class="fas fa-lock"></i>

<input

type="password"

id="confirmPassword"

name="confirm_password"

placeholder="Confirm password"

autocomplete="new-password"

required>

<button

type="button"

class="toggle-password"

onclick="togglePassword('confirmPassword')">

<i class="fas fa-eye"></i>

</button>

</div>

</div>

<div
id="passwordMatch"
class="password-match">

Passwords do not match

</div>


<button

type="submit"

class="login-btn">

<i class="fas fa-user-plus"></i>

<span>Create Account</span>

</button>


<div class="switch-text">

Already have an account?

<a
href="#"
onclick="showLogin();return false;">

Login

</a>

</div>

</form>

</div>


<!-- ==========================================
Footer
========================================== -->

<div class="footer">

© 2026 StudyIQ

<br>

AI Powered Quiz Generator

</div>


<!-- ==========================================
Loading Screen
========================================== -->

<div
class="loading-screen"
id="loadingScreen">

<div class="loader"></div>

<h3>Please Wait...</h3>

<p>

Processing your request

</p>

</div>

</div>

</div>


<script src="js/script.js"></script>

</body>

</html>