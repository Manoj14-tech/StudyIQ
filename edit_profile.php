<?php

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require_once "php/session_check.php";
require_once "php/config.php";

$user_id = $_SESSION["user_id"];

// Get user details
$stmt = $conn->prepare("
SELECT
first_name,
last_name,
email,
phone,
profile_photo
FROM users
WHERE id=?
");

$stmt->bind_param("i",$user_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0){

    header("Location: profile.php");
    exit();

}

$user = $result->fetch_assoc();

$stmt->close();

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Profile</title>

<link rel="stylesheet"
href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h2>Edit Profile</h2>

</div>

<div class="content">

<div class="card fade">

<h2>

<i class="fas fa-user-edit"></i>

Edit Profile

</h2>

<form

action="php/update_profile.php"

method="POST"

id="profileForm"

>

<div class="form-grid">

<div>

<label>

First Name

</label>

<input

type="text"

name="first_name"

value="<?= htmlspecialchars($user["first_name"]); ?>"

required>

</div>

<div>

<label>

Last Name

</label>

<input

type="text"

name="last_name"

value="<?= htmlspecialchars($user["last_name"]); ?>"

required>

</div>

<div>

<label>

Email

</label>

<input

type="email"

name="email"

value="<?= htmlspecialchars($user["email"]); ?>"

required>

</div>

<div>

<label>

Phone

</label>

<input

type="text"

name="phone"

value="<?= htmlspecialchars($user["phone"]); ?>">

</div>

</div>

<br>

<button

type="submit"

class="btn">

<i class="fas fa-save"></i>

Save Changes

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

</body>

</html>

<?php

if(isset($conn)){

    $conn->close();

}

?>