<?php

require_once "session_check.php";
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../profile.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$first_name = trim($_POST["first_name"]);
$last_name  = trim($_POST["last_name"]);
$email      = trim($_POST["email"]);
$phone      = trim($_POST["phone"]);

// Check if email already exists for another user
$stmt = $conn->prepare("
SELECT id
FROM users
WHERE email = ?
AND id != ?
");

$stmt->bind_param("si", $email, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $_SESSION["error"] = "Email already exists.";

    header("Location: ../edit_profile.php");
    exit();

}

$stmt->close();

// Update Profile
$stmt = $conn->prepare("
UPDATE users

SET

first_name=?,
last_name=?,
email=?,
phone=?

WHERE id=?
");

$stmt->bind_param(
"ssssi",
$first_name,
$last_name,
$email,
$phone,
$user_id
);

if($stmt->execute()){

    $_SESSION["first_name"] = $first_name;

    $_SESSION["success"] =
    "Profile updated successfully.";

}else{

    $_SESSION["error"] =
    "Unable to update profile.";

}

$stmt->close();

header("Location: ../profile.php");
exit();

?>