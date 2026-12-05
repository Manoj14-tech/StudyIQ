<?php

require_once "session_check.php";
require_once "config.php";

if($_SERVER["REQUEST_METHOD"]!="POST"){

header("Location: ../change_password.php");
exit();

}

$user_id = $_SESSION["user_id"];

$current = $_POST["current_password"];

$new = $_POST["new_password"];

$confirm = $_POST["confirm_password"];

if($new !== $confirm){

$_SESSION["error"] = "Passwords do not match.";

header("Location: ../change_password.php");

exit();

}

$stmt = $conn->prepare("

SELECT password

FROM users

WHERE id=?

");

$stmt->bind_param("i",$user_id);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();

if(!password_verify($current,$user["password"])){

$_SESSION["error"] = "Current password is incorrect.";

header("Location: ../change_password.php");

exit();

}

if(strlen($new) < 8){

$_SESSION["error"]="Password must contain at least 8 characters.";

header("Location: ../change_password.php");

exit();

}

if(!preg_match('/[A-Z]/',$new)

||

!preg_match('/[a-z]/',$new)

||

!preg_match('/[0-9]/',$new)

||

!preg_match('/[\W]/',$new)

){

$_SESSION["error"]="Password must contain uppercase, lowercase, number and special character.";

header("Location: ../change_password.php");

exit();

}

$newHash = password_hash($new,PASSWORD_DEFAULT);

$stmt = $conn->prepare("

UPDATE users

SET password=?

WHERE id=?

");

$stmt->bind_param(

"si",

$newHash,

$user_id

);

if($stmt->execute()){

$_SESSION["success"] =

"Password updated successfully.";

}else{

$_SESSION["error"] =

"Unable to update password.";

}

$stmt->close();

header("Location: ../change_password.php");

exit();

?>