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

$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");
$confirm_password = trim($_POST["confirm_password"] ?? "");

// ================================
// Validate Input
// ================================

if (
    empty($first_name) ||
    empty($last_name) ||
    empty($email) ||
    empty($password) ||
    empty($confirm_password)
) {
    die("Please fill all the fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid Email Address.");
}

if ($password !== $confirm_password) {
    die("Passwords do not match.");
}

if (strlen($password) < 8) {
    die("Password must be at least 8 characters.");
}

// ================================
// Check Existing Email
// ================================

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");

if (!$check) {
    die("Database Error: " . $conn->error);
}

$check->bind_param("s", $email);

if (!$check->execute()) {
    die("Database Error: " . $check->error);
}

$check->store_result();

if ($check->num_rows > 0) {

    $check->close();
    $conn->close();

    die("Email already registered.");
}

$check->close();

// ================================
// Encrypt Password
// ================================

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

if ($hashed_password === false) {
    die("Password encryption failed.");
}

// ================================
// Insert User
// ================================

$stmt = $conn->prepare("
INSERT INTO users
(
    first_name,
    last_name,
    email,
    password
)
VALUES
(
    ?, ?, ?, ?
)
");

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param(
    "ssss",
    $first_name,
    $last_name,
    $email,
    $hashed_password
);

if (!$stmt->execute()) {

    $stmt->close();
    $conn->close();

    die("Registration Failed.");
}

// ================================
// Success
// ================================

$_SESSION["success"] = "Registration Successful. Please Login.";

$stmt->close();
$conn->close();

header("Location: ../index.php");
exit();
?>