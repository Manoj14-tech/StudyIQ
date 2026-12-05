<?php

session_start();

require_once "config.php";
require_once "mail.php";

if($_SERVER["REQUEST_METHOD"]!="POST"){

    header("Location: ../forgot_password.php");
    exit();

}

$email=trim($_POST["email"]);

// ==============================
// Check Email
// ==============================

$stmt=$conn->prepare("

SELECT
id,
first_name,
email

FROM users

WHERE email=?

LIMIT 1

");

$stmt->bind_param("s",$email);

$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows==0){

    $_SESSION["error"]="No account found with this email.";

    header("Location: ../forgot_password.php");

    exit();

}

$user=$result->fetch_assoc();

$stmt->close();

// ==============================
// Generate OTP
// ==============================

$otp=random_int(100000,999999);

$expiry=date("Y-m-d H:i:s",strtotime("+10 minutes"));

// ==============================
// Save OTP
// ==============================

$stmt=$conn->prepare("

UPDATE users

SET

otp=?,
otp_expiry=?

WHERE id=?

");

$stmt->bind_param(

"ssi",

$otp,

$expiry,

$user["id"]

);

$stmt->execute();

$stmt->close();

// ==============================
// Send Email
// ==============================

$response=sendOTP(

$user["email"],

$user["first_name"],

$otp

);

if($response["success"]){

    $_SESSION["success"]="OTP sent successfully.";

    $_SESSION["reset_email"]=$user["email"];

    header("Location: ../verify_otp.php");

    exit();

}else{

    $_SESSION["error"]="Unable to send OTP.<br>".$response["message"];

    header("Location: ../forgot_password.php");

    exit();

}
?>