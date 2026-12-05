<?php
session_start();

include "config.php";

// ================================
// Check Login
// ================================

if (!isset($_SESSION["user_id"])) {

    header("Location: ../index.php");
    exit();

}

$user_id = $_SESSION["user_id"];

// ================================
// Validate Form Submission
// ================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../quiz.php");
    exit();

}

if (!isset($_POST["question_id"]) || !isset($_POST["answer"])) {

    die("No quiz answers received.");

}

$questionIds = $_POST["question_id"] ?? [];
$userAnswers = $_POST["answer"] ?? [];

if (!is_array($questionIds) || !is_array($userAnswers)) {

    die("Invalid quiz submission.");

}

// ================================
// Initialize Score Variables
// ================================

$totalQuestions = count($questionIds);

$correctAnswers = 0;

$wrongAnswers = 0;

// ================================
// Check Answers
// ================================

$difficulty = "Medium";

foreach ($questionIds as $questionId) {

    $stmt = $conn->prepare("

        SELECT
            question,
            correct_answer,
            difficulty
        FROM quiz_questions
        WHERE id=? AND user_id=?

    ");

    $stmt->bind_param("ii", $questionId, $user_id);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        $correct = strtoupper(trim($row["correct_answer"]));

        $user = strtoupper(trim($userAnswers[$questionId] ?? ""));

		if (!in_array($user, ["A", "B", "C", "D"])) {

			$user = "";

		}

        if ($user === $correct) {

            $correctAnswers++;

        } else {

            $wrongAnswers++;

        }

        $difficulty = $row["difficulty"];

    }

    $stmt->close();

}

// ================================
// Calculate Score
// ================================

$score = 0;

if ($totalQuestions > 0) {

    $score = (int)round(
        ($correctAnswers / $totalQuestions) * 100
    );

}

// ================================
// Topic
// ================================

$topic = $_SESSION["quiz_topic"] ?? "AI Generated Quiz";

// ================================
// Time Taken
// ================================

$timeTaken = 0;

if (isset($_SESSION["quiz_start_time"])) {

    $timeTaken = time() - $_SESSION["quiz_start_time"];

    unset($_SESSION["quiz_start_time"]);

}

// ================================
// Save Result
// ================================

$stmt = $conn->prepare("

INSERT INTO quiz_history
(
    user_id,
    topic,
    score,
    total_questions,
    correct_answers,
    time_taken,
    difficulty
)
VALUES
(?,?,?,?,?,?,?)

");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(

    "isiiiis",

    $user_id,
    $topic,
    $score,
    $totalQuestions,
    $correctAnswers,
    $timeTaken,
    $difficulty

);

if (!$stmt->execute()) {

    die("Database Error: " . $stmt->error);

}

$stmt->close();

$delete = $conn->prepare(

    "DELETE FROM quiz_questions WHERE user_id=?"

);

$delete->bind_param("i", $user_id);

$delete->execute();

$delete->close();

$conn->close();

// ================================
// Store Result in Session
// ================================

$_SESSION["score"] = $score;
$_SESSION["correct"] = $correctAnswers;
$_SESSION["wrong"] = $wrongAnswers;
$_SESSION["total"] = $totalQuestions;

// ================================
// Redirect
// ================================

header("Location: ../report.php");

exit();

?>