```php
<?php

error_reporting(E_ALL);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/groq_api.php";

// =========================================
// Check Login
// =========================================

if (!isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

$user_id = (int) $_SESSION["user_id"];

// =========================================
// Check Study Material
// =========================================

if (
    !isset($_SESSION["study_text"]) ||
    !is_string($_SESSION["study_text"]) ||
    trim($_SESSION["study_text"]) === ""
) {
    http_response_code(400);
    exit("Study material not found. Please upload your material again.");
}

$studyText = trim($_SESSION["study_text"]);

$difficulty = $_SESSION["difficulty"] ?? "Medium";
$questionCount = (int) ($_SESSION["question_count"] ?? 10);

// Validate difficulty.
$allowedDifficulties = ["Easy", "Medium", "Hard"];

if (!in_array($difficulty, $allowedDifficulties, true)) {
    $difficulty = "Medium";
}

// Prevent excessively large quiz requests.
if ($questionCount < 1 || $questionCount > 30) {
    $questionCount = 10;
}

// =========================================
// Generate Quiz
// =========================================

try {

    $response = generateQuiz(
        $studyText,
        $difficulty,
        $questionCount
    );

    if (!is_string($response) || trim($response) === "") {
        throw new Exception(
            "The AI service returned an empty response."
        );
    }

    // =====================================
    // Decode JSON
    // =====================================

    $quiz = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception(
            "The AI returned invalid JSON: " .
            json_last_error_msg()
        );
    }

    if (
        !isset($quiz["questions"]) ||
        !is_array($quiz["questions"])
    ) {
        throw new Exception(
            "The AI response does not contain a valid questions array."
        );
    }

    // =====================================
    // Validate Questions
    // =====================================

    $validQuestions = [];

    $requiredFields = [
        "question",
        "option_a",
        "option_b",
        "option_c",
        "option_d",
        "correct_answer",
        "explanation"
    ];

    foreach ($quiz["questions"] as $question) {

        if (!is_array($question)) {
            continue;
        }

        $valid = true;

        foreach ($requiredFields as $field) {

            if (
                !isset($question[$field]) ||
                !is_string($question[$field]) ||
                trim($question[$field]) === ""
            ) {
                $valid = false;
                break;
            }

        }

        if (!$valid) {
            continue;
        }

        $correctAnswer = strtoupper(
            trim($question["correct_answer"])
        );

        if (
            !in_array(
                $correctAnswer,
                ["A", "B", "C", "D"],
                true
            )
        ) {
            continue;
        }

        $validQuestions[] = [
            "question" => trim($question["question"]),
            "option_a" => trim($question["option_a"]),
            "option_b" => trim($question["option_b"]),
            "option_c" => trim($question["option_c"]),
            "option_d" => trim($question["option_d"]),
            "correct_answer" => $correctAnswer,
            "explanation" => trim($question["explanation"])
        ];

        if (count($validQuestions) >= $questionCount) {
            break;
        }

    }

    if (count($validQuestions) === 0) {
        throw new Exception(
            "The AI did not generate any valid questions. Please try again."
        );
    }

    // =====================================
    // Database Transaction
    // =====================================

    if (!isset($conn) || !($conn instanceof mysqli)) {
        throw new Exception(
            "Database connection is unavailable."
        );
    }

    $conn->begin_transaction();

    try {

        // Delete previous questions for this user.
        $delete = $conn->prepare(
            "DELETE FROM quiz_questions WHERE user_id = ?"
        );

        if (!$delete) {
            throw new Exception($conn->error);
        }

        $delete->bind_param("i", $user_id);
        $delete->execute();
        $delete->close();

        // Prepare insertion.
        $stmt = $conn->prepare("
            INSERT INTO quiz_questions (
                user_id,
                question,
                option_a,
                option_b,
                option_c,
                option_d,
                correct_answer,
                explanation,
                difficulty
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $_SESSION["quiz_questions"] = [];

        foreach ($validQuestions as $question) {

            $questionText = $question["question"];
            $optionA = $question["option_a"];
            $optionB = $question["option_b"];
            $optionC = $question["option_c"];
            $optionD = $question["option_d"];
            $correctAnswer = $question["correct_answer"];
            $explanation = $question["explanation"];

            $stmt->bind_param(
                "issssssss",
                $user_id,
                $questionText,
                $optionA,
                $optionB,
                $optionC,
                $optionD,
                $correctAnswer,
                $explanation,
                $difficulty
            );

            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }

            $_SESSION["quiz_questions"][] = $question;
        }

        $stmt->close();

        $conn->commit();

    } catch (Throwable $e) {

        $conn->rollback();

        throw $e;

    }

    $conn->close();

    // =====================================
    // Clear Session
    // =====================================

    unset($_SESSION["study_text"]);
    unset($_SESSION["uploaded_file"]);

    // =====================================
    // Redirect
    // =====================================

    header("Location: ../take_quiz.php");
    exit();

} catch (Throwable $e) {

    error_log(
        "StudyIQ quiz generation error for user " .
        $user_id . ": " . $e->getMessage()
    );

    http_response_code(500);

    echo "Unable to generate your quiz. Please try again.";

    exit();

}

?>
```
