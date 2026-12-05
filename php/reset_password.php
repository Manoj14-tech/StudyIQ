<?php

session_start();

require_once "config.php";

/* ==========================================
   Check Session
========================================== */

if(!isset($_SESSION["reset_user_id"])){

    header("Location: ../forgot_password.php");
    exit();

}

/* ==========================================
   Check Request
========================================== */

if($_SERVER["REQUEST_METHOD"]!="POST"){

    header("Location: ../reset_password.php");
    exit();

}

$user_id=$_SESSION["reset_user_id"];

$password=trim($_POST["password"]);
$confirm_password=trim($_POST["confirm_password"]);

/* ==========================================
   Validate Password
========================================== */

if(strlen($password)<8){

    $_SESSION["error"]="Password must be at least 8 characters.";

    header("Location: ../reset_password.php");
    exit();

}

if($password!=$confirm_password){

    $_SESSION["error"]="Passwords do not match.";

    header("Location: ../reset_password.php");
    exit();

}

/* ==========================================
   Hash Password
========================================== */

$hashedPassword=password_hash($password,PASSWORD_DEFAULT);

/* ==========================================
   Update Password
========================================== */

$stmt=$conn->prepare("

UPDATE users

SET

password=?,
otp=NULL,
otp_expiry=NULL

WHERE id=?

");

$stmt->bind_param(

"si",

$hashedPassword,

$user_id

);

if(!$stmt->execute()){

    $_SESSION["error"]="Unable to reset password.";

    header("Location: ../reset_password.php");
    exit();

}

$stmt->close();

/* ==========================================
   Clear Session
========================================== */

unset($_SESSION["reset_user_id"]);
unset($_SESSION["reset_email"]);

/* ==========================================
   Success
========================================== */

$_SESSION["success"]="Password reset successfully. Please login.";

header("Location: ../index.php");

exit();

?>