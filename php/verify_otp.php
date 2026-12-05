<?php

session_start();

require_once "config.php";

/* ==========================================
   Check Session
========================================== */

if (!isset($_SESSION["reset_email"])) {

    header("Location: ../forgot_password.php");
    exit();

}

/* ==========================================
   Check Request
========================================== */

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: ../verify_otp.php");
    exit();

}

$email = $_SESSION["reset_email"];
$otp = trim($_POST["otp"]);

/* ==========================================
   Verify OTP
========================================== */

$stmt = $conn->prepare("

SELECT

id,
otp,
otp_expiry

FROM users

WHERE email=?

LIMIT 1

");

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    $_SESSION["error"] = "User not found.";

    header("Location: ../forgot_password.php");
    exit();

}

$user = $result->fetch_assoc();

$stmt->close();

/* ==========================================
   Validate OTP
========================================== */

if ($user["otp"] != $otp) {

    $_SESSION["error"] = "Invalid OTP.";

    header("Location: ../verify_otp.php");
    exit();

}

/* ==========================================
   Check Expiry
========================================== */

if (strtotime($user["otp_expiry"]) < time()) {

    $_SESSION["error"] = "OTP has expired. Please request a new OTP.";

    header("Location: ../forgot_password.php");
    exit();

}

/* ==========================================
   OTP Verified
========================================== */

$_SESSION["reset_user_id"] = $user["id"];

header("Location: ../reset_password.php");
exit();

?>