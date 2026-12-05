<?php

session_start();

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: ../email_settings.php");
    exit();

}

$email = trim($_POST["email"]);
$app_password = trim($_POST["app_password"]);

if (empty($email) || empty($app_password)) {

    $_SESSION["error"] = "Please fill all fields.";

    header("Location: ../email_settings.php");
    exit();

}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $_SESSION["error"] = "Invalid email address.";

    header("Location: ../email_settings.php");
    exit();

}

/* =====================================
   Check if settings already exist
===================================== */

$result = $conn->query("SELECT id FROM smtp_settings LIMIT 1");

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $stmt = $conn->prepare("
        UPDATE smtp_settings
        SET
            email=?,
            app_password=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssi",
        $email,
        $app_password,
        $row["id"]
    );

} else {

    $stmt = $conn->prepare("
        INSERT INTO smtp_settings
        (
            email,
            app_password
        )
        VALUES
        (
            ?,?
        )
    ");

    $stmt->bind_param(
        "ss",
        $email,
        $app_password
    );

}

if ($stmt->execute()) {

    $_SESSION["success"] = "Email settings saved successfully.";

} else {

    $_SESSION["error"] = "Unable to save settings.";

}

$stmt->close();

$conn->close();

header("Location: ../email_settings.php");
exit();

?>