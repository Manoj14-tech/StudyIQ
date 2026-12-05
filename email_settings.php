<?php

session_start();

require_once "php/config.php";

$result = $conn->query("SELECT * FROM smtp_settings LIMIT 1");

$data = $result->fetch_assoc();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Email Settings</title>

<link rel="stylesheet" href="css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<div class="login-container">

<div class="login-card">

<h2 style="text-align:center;">

Email Settings

</h2>

<br>

<?php

if(isset($_SESSION["success"])){

echo '<div class="success-message">'.$_SESSION["success"].'</div>';

unset($_SESSION["success"]);

}

if(isset($_SESSION["error"])){

echo '<div class="error-message">'.$_SESSION["error"].'</div>';

unset($_SESSION["error"]);

}

?>

<form

action="php/save_email_settings.php"

method="POST">

<label>

Gmail Address

</label>

<input

type="email"

name="email"

value="<?= htmlspecialchars($data["email"] ?? "") ?>"

required>

<br><br>

<label>

Google App Password

</label>

<input

type="password"

name="app_password"

value="<?= htmlspecialchars($data["app_password"] ?? "") ?>"

required>

<br><br>

<button

class="btn"

type="submit">

Save Settings

</button>

</form>

</div>

</div>

</body>

</html>