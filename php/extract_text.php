<?php
session_start();

// ================================
// Check Login
// ================================

if (empty($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

// ================================
// Case 1 : User Pasted Notes
// ================================

if (
    !empty($_SESSION["study_text"]) &&
    trim($_SESSION["study_text"]) !== ""
) {

    header("Location: generate_quiz.php");
    exit();
}

// ================================
// Check Uploaded File
// ================================

if (empty($_SESSION["uploaded_file"])) {
    die("No uploaded file found.");
}

$file = $_SESSION["uploaded_file"];

if (!file_exists($file)) {
    die("Uploaded file not found.");
}

if (!is_readable($file)) {
    die("Unable to read uploaded file.");
}

// ================================
// File Extension
// ================================

$extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

$studyText = "";

// ================================
// Load Composer
// ================================

if ($extension === "pdf" || $extension === "docx") {

    if (!file_exists("../vendor/autoload.php")) {
        die("Composer dependencies not installed.");
    }

    require_once "../vendor/autoload.php";
}

// ================================
// TXT Reader
// ================================

if ($extension === "txt") {

    $studyText = file_get_contents($file);

    if ($studyText === false) {
        die("Unable to read TXT file.");
    }
}

// ================================
// PDF Reader
// ================================

elseif ($extension === "pdf") {

    try {

        $parser = new Smalot\PdfParser\Parser();

        $pdf = $parser->parseFile($file);

        $studyText = $pdf->getText();

    } catch (Exception $e) {

        die("Unable to read PDF file.");

    }
}

// ================================
// DOCX Reader
// ================================

elseif ($extension === "docx") {

    try {

        $phpWord = \PhpOffice\PhpWord\IOFactory::load($file);

        foreach ($phpWord->getSections() as $section) {

            foreach ($section->getElements() as $element) {

                if (method_exists($element, "getText")) {

                    $studyText .= $element->getText() . PHP_EOL;

                }

            }

        }

    } catch (Exception $e) {

        die("Unable to read DOCX file.");

    }
}

// ================================
// Unsupported File
// ================================

else {

    die("Unsupported file format.");

}

// ================================
// Clean Extracted Text
// ================================

$studyText = trim($studyText);

if ($studyText === "") {
    die("No readable text found in the uploaded file.");
}

// ================================
// Store Text
// ================================

$_SESSION["study_text"] = $studyText;

// Remove uploaded file session

unset($_SESSION["uploaded_file"]);

// ================================
// Continue
// ================================

header("Location: generate_quiz.php");
exit();

?>