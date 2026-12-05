<?php

session_start();

require_once "config.php";

if($_SERVER["REQUEST_METHOD"] != "POST"){

    header("Location: ../contact.php");
    exit();

}

/* ==========================================
   Get Form Data
========================================== */

$name = htmlspecialchars(trim($_POST["name"] ?? ""));
$email = htmlspecialchars(trim($_POST["email"] ?? ""));
$phone = htmlspecialchars(trim($_POST["phone"] ?? ""));
$subject = htmlspecialchars(trim($_POST["subject"] ?? ""));
$message = htmlspecialchars(trim($_POST["message"] ?? ""));

/* ==========================================
   Validation
========================================== */

$name = trim($name);
$email = trim($email);
$phone = trim($phone);
$subject = trim($subject);
$message = trim($message);

if(
    empty($name) ||
    empty($email) ||
    empty($subject) ||
    empty($message)
){

    $_SESSION["error"]="Please fill in all required fields.";

    header("Location: ../contact.php");
    exit();

}

/* Name Validation */

if(!preg_match("/^[A-Za-z ]{3,100}$/",$name)){

    $_SESSION["error"]="Enter a valid name.";

    header("Location: ../contact.php");
    exit();

}

/* Email Validation */

if(!filter_var($email,FILTER_VALIDATE_EMAIL)
||
strlen($email)>150
){

$_SESSION["error"]="Invalid email.";

header("Location: ../contact.php");

exit();

}

/* Phone Validation */

if(!empty($phone)){

if(!preg_match("/^[0-9]{10}$/",$phone)){

    $_SESSION["error"]="Phone number must contain exactly 10 digits.";

    header("Location: ../contact.php");
    exit();

}

}

/* Subject Validation */

if(strlen($subject)<5){

    $_SESSION["error"]="Subject should contain at least 5 characters.";

    header("Location: ../contact.php");
    exit();

}

/* Message Validation */

if(strlen($message)>1000){

$_SESSION["error"]="Message is too long.";

header("Location: ../contact.php");

exit();

}

/* ==========================================
   Save Message
========================================== */

$stmt = $conn->prepare("

INSERT INTO contact_messages

(

name,
email,
phone,
subject,
message

)

VALUES

(

?,?,?,?,?

)

");

$stmt->bind_param(

"sssss",

$name,
$email,
$phone,
$subject,
$message

);

if($stmt->execute()){

    $_SESSION["success"] =
    "Your message has been sent successfully.";

}else{

    $_SESSION["error"] =
    "Unable to send your message. Please try again.";

}

$stmt->close();

$conn->close();

header("Location: ../contact.php");

exit();

?>

<li>

<a href="contact.php">

<i class="fas fa-envelope"></i>

Contact Us

</a>

</li>

<?php

if(isset($conn)){

$conn->close();

}

?>