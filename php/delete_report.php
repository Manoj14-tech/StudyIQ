<?php

require_once "session_check.php";
require_once "config.php";

if(!isset($_GET["id"])){

    header("Location: ../report.php");
    exit();

}

$user_id = $_SESSION["user_id"];

$id = (int)$_GET["id"];

$stmt = $conn->prepare("

DELETE FROM quiz_history

WHERE id=?

AND user_id=?

");

$stmt->bind_param(

"ii",

$id,

$user_id

);

$stmt->execute();

$stmt->close();

header("Location: ../report.php");

exit();

?>