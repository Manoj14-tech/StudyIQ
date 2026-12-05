<?php
session_start();

include "config.php";

// ================================
// Check Login
// ================================

if (empty($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// ================================
// Allow POST Requests Only
// ================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../dashboard.php");
    exit();
}

// ================================
// Get Form Data
// ================================

$difficulty = trim($_POST["difficulty"] ?? "");
$question_count = (int)($_POST["question_count"] ?? 0);
$study_text = trim($_POST["study_text"] ?? "");

// ================================
// Validate Difficulty
// ================================

$allowedDifficulty = ["Easy", "Medium", "Hard"];

if (!in_array($difficulty, $allowedDifficulty, true)) {
    die("Invalid difficulty selected.");
}

// ================================
// Validate Question Count
// ================================

$allowedQuestions = [5, 10, 15, 20];

if (!in_array($question_count, $allowedQuestions, true)) {
    die("Invalid number of questions.");
}

// Save settings in session

$_SESSION["difficulty"] = $difficulty;
$_SESSION["question_count"] = $question_count;

// ================================
// Case 1 : Study Text Entered
// ================================

if (!empty($study_text)) {

    if (strlen($study_text) < 50) {
        die("Please enter more study material.");
    }

    $_SESSION["study_text"] = $study_text;

    header("Location: extract_text.php");
    exit();
}

// ================================
// Case 2 : File Upload
// ================================

if (
    !isset($_FILES["study_file"]) ||
    $_FILES["study_file"]["error"] === UPLOAD_ERR_NO_FILE
) {
    die("Please upload a file or paste study notes.");
}

$file = $_FILES["study_file"];

// Upload Errors

if ($file["error"] !== UPLOAD_ERR_OK) {
    die("File upload failed.");
}

// ================================
// Validate File Extension
// ================================

$allowedExtensions = ["pdf", "docx", "txt"];

$originalName = basename($file["name"]);

$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions, true)) {
    die("Only PDF, DOCX and TXT files are allowed.");
}

// ================================
// Validate File Size
// ================================

$maxSize = 100 * 1024 * 1024;

if ($file["size"] > $maxSize) {
    die("Maximum file size is 100 MB.");
}

// ================================
// Upload Folder
// ================================

$uploadFolder = "../uploads/";

if (!is_dir($uploadFolder)) {

    if (!mkdir($uploadFolder, 0755, true)) {
        die("Unable to create upload directory.");
    }
}

// ================================
// Generate Safe File Name
// ================================

$newFileName =
    uniqid("study_", true) . "." . $extension;

$destination = $uploadFolder . $newFileName;

// ================================
// Move Uploaded File
// ================================

if (!move_uploaded_file($file["tmp_name"], $destination)) {
    die("Unable to save uploaded file.");
}

// ================================
// Save Upload Information
// ================================

$stmt = $conn->prepare("
    INSERT INTO uploaded_files
    (
        user_id,
        file_name,
        file_path,
        file_type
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
    "isss",
    $user_id,
    $newFileName,
    $destination,
    $extension
);

if (!$stmt->execute()) {

    $stmt->close();
    $conn->close();

    die("Unable to save upload details.");
}

$stmt->close();

$_SESSION["uploaded_file"] = $destination;

$conn->close();

// ================================
// Continue
// ================================

header("Location: extract_text.php");
exit();

?>