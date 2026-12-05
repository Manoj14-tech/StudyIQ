<?php

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require_once "php/session_check.php";
require_once "php/config.php";

$success = $_SESSION["success"] ?? "";
$error = $_SESSION["error"] ?? "";

unset($_SESSION["success"]);
unset($_SESSION["error"]);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Change Password</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h2>

Change Password

</h2>

</div>

<div class="content">

<?php if($success): ?>

<div class="success">

<?= htmlspecialchars($success); ?>

</div>

<?php endif; ?>

<?php if($error): ?>

<div class="error">

<?= htmlspecialchars($error); ?>

</div>

<?php endif; ?>

<div class="card fade">

<h2>

<i class="fas fa-lock"></i>

Update Password

</h2>

<form

action="php/update_password.php"

method="POST"

id="passwordForm">

<label>

Current Password

</label>

<div class="password-box">

<input

type="password"

id="currentPassword"

name="current_password"

required>

<button

type="button"

class="toggle-password"

data-target="currentPassword">

<i class="fas fa-eye"></i>


</button>

</div>

<label>

New Password

</label>

<div class="password-box">

<input

type="password"

id="newPassword"

name="new_password"

required>

<button

type="button"

class="toggle-password"

data-target="newPassword">

<i class="fas fa-eye"></i>


</button>

</div>

<label>

Confirm Password

</label>

<div class="password-box">

<input

type="password"

id="confirmPassword"

name="confirm_password"

required>

<button

type="button"

class="toggle-password"

data-target="confirmPassword">

<i class="fas fa-eye"></i>


</button>

</div>

<br><br>

<button

class="btn"

type="submit">

<i class="fas fa-key"></i>

Update Password

</button>

<a

href="profile.php"

class="btn btn-secondary">

Cancel

</a>

</form>

</div>

<?php include "includes/footer.php"; ?>

</div>

</div>

<script src="js/script.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".toggle-password").forEach(function(button){

        button.addEventListener("click", function(){

            const input = document.getElementById(button.dataset.target);

            if (!input) return;

            if (input.type === "password") {

                input.type = "text";
                button.innerHTML = '<i class="fas fa-eye-slash"></i>';

            } else {

                input.type = "password";
                button.innerHTML = '<i class="fas fa-eye"></i>';

            }

        });

    });

});
</script>

</body>

</html>

<?php

if(isset($conn)){

    $conn->close();

}

?>