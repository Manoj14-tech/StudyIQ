<?php

require_once "session_check.php";
require_once "config.php";

$user_id = $_SESSION["user_id"];

if(!isset($_FILES["profile_photo"])){

    header("Location: ../profile.php");
    exit();

}

$file = $_FILES["profile_photo"];

$maxSize = 2 * 1024 * 1024;

if($file["size"] > $maxSize){

    $_SESSION["error"] = "Image size should not exceed 2 MB.";

    header("Location: ../profile.php");

    exit();

}

$finfo = finfo_open(FILEINFO_MIME_TYPE);

$mime = finfo_file($finfo,$file["tmp_name"]);

finfo_close($finfo);

$allowedMime = [

"image/jpeg",

"image/png",

"image/webp"

];

if(!in_array($mime,$allowedMime)){

    $_SESSION["error"] = "Invalid image.";

    header("Location: ../profile.php");

    exit();

}
if($file["error"] != 0){

    $_SESSION["error"] = "Upload failed.";

    header("Location: ../profile.php");
    exit();

}

$allowed = ["jpg","jpeg","png","webp"];

$extension = strtolower(

pathinfo(
$file["name"],
PATHINFO_EXTENSION)

);

if(!in_array($extension,$allowed)){

    $_SESSION["error"] =
    "Only JPG, PNG and WEBP images are allowed.";

    header("Location: ../profile.php");
    exit();

}

$newName =

"profile_".$user_id."_".time().".".$extension;

$destination =

"../uploads/profile/".$newName;

if(move_uploaded_file(

$file["tmp_name"],

$destination

)){

$stmt = $conn->prepare("

UPDATE users

SET profile_photo=?

WHERE id=?

");

$stmt->bind_param(

"si",

$newName,

$user_id

);

$stmt->execute();

$stmt->close();

$_SESSION["success"] =
"Profile photo updated successfully.";

}else{

$_SESSION["error"] =
"Unable to upload profile photo.";

}

header("Location: ../profile.php");

exit();

$stmt = $conn->prepare("

SELECT profile_photo

FROM users

WHERE id=?

");

$stmt->bind_param("i",$user_id);

$stmt->execute();

$old = $stmt->get_result()->fetch_assoc();

$stmt->close();

if(

!empty($old["profile_photo"])

&&

file_exists("../uploads/profile/".$old["profile_photo"])

){

unlink("../uploads/profile/".$old["profile_photo"]);

}
?>