<?php
session_start();

include "config.php";

// ================================
// Allow POST Requests Only
// ================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

// ================================
// Get Form Data
// ================================

$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

// ================================
// Validate Input
// ================================

if (empty($email) || empty($password)) {
    die("Please enter both Email and Password.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid Email Address.");
}

// ================================
// Find User
// ================================

$stmt = $conn->prepare("
    SELECT
        id,
        first_name,
        last_name,
        email,
        password
    FROM users
    WHERE email = ?
");

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param("s", $email);

if (!$stmt->execute()) {
    die("Database Error: " . $stmt->error);
}

$result = $stmt->get_result();

// ================================
// Verify User
// ================================

if ($result->num_rows !== 1) {

    $stmt->close();
    $conn->close();

    die("Invalid Email or Password.");
}

$user = $result->fetch_assoc();

// ================================
// Verify Password
// ================================

if (!password_verify($password, $user["password"])) {

    $stmt->close();
    $conn->close();

    die("Invalid Email or Password.");
}

// ================================
// Secure Session
// ================================

session_regenerate_id(true);

// ================================
// Store User Data
// ================================

$_SESSION["user_id"] = $user["id"];
$_SESSION["first_name"] = $user["first_name"];
$_SESSION["last_name"] = $user["last_name"];
$_SESSION["email"] = $user["email"];

// ================================
// Close Resources
// ================================

$stmt->close();
$conn->close();

// ================================
// Redirect
// ================================

header("Location: ../quiz.php");
exit();

?>