<?php

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require_once "php/session_check.php";

if (
    !isset($_SESSION["quiz_result"]) ||
    empty($_SESSION["quiz_result"]["questions"])
) {

    header("Location: dashboard.php");
    exit();

}

$result = $_SESSION["quiz_result"];

$score = $result["score"];
$correct = $result["correct"];
$wrong = $result["wrong"];
$badge = $result["badge"];
$color = $result["color"];
$questions = $result["questions"];

$first_name = htmlspecialchars(
    $_SESSION["first_name"] ?? "User"
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Quiz Result | StudyIQ

</title>

<link
rel="stylesheet"
href="css/style.css">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h2>

Quiz Result

</h2>

<div class="user">

Welcome

<strong>

<?= ucfirst($first_name) ?>

</strong>

👋

</div>

</div>

<div class="content">

<!-- ==========================================
     Result Summary
========================================== -->

<div class="card fade">

<h2>

<i
class="fas fa-award"
aria-hidden="true"></i>

Quiz Completed Successfully

</h2>

<p class="section-description">

Congratulations!

Your AI quiz has been evaluated successfully.

</p>

<div class="grid">

<div class="stat">

<i class="fas fa-star fa-2x"></i>

<h2>

<?= $score ?>%

</h2>

<p>

Final Score

</p>

</div>

<div class="stat">

<i class="fas fa-check-circle fa-2x"></i>

<h2>

<?= $correct ?>

</h2>

<p>

Correct Answers

</p>

</div>

<div class="stat">

<i class="fas fa-times-circle fa-2x"></i>

<h2>

<?= $wrong ?>

</h2>

<p>

Wrong Answers

</p>

</div>

<div class="stat">

<i
class="fas fa-trophy fa-2x"
style="color:<?= $color ?>;"></i>

<h2
style="color:<?= $color ?>;">

<?= $badge ?>

</h2>

<p>

Performance

</p>

</div>

</div>

</div>

<!-- ======================================================
     Performance Statistics
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-chart-pie"></i>

        Performance Statistics

    </h2>

    <p class="section-description">

        Here's a summary of your performance in this quiz.

    </p>

    <div class="grid">

        <!-- Score -->

        <div class="stat">

            <i class="fas fa-percentage fa-2x"></i>

            <h2>

                <?= $score ?>%

            </h2>

            <p>

                Overall Score

            </p>

        </div>

        <!-- Correct -->

        <div class="stat">

            <i class="fas fa-check fa-2x"></i>

            <h2 class="correct">

                <?= $correct ?>

            </h2>

            <p>

                Correct Answers

            </p>

        </div>

        <!-- Wrong -->

        <div class="stat">

            <i class="fas fa-xmark fa-2x"></i>

            <h2 class="wrong">

                <?= $wrong ?>

            </h2>

            <p>

                Wrong Answers

            </p>

        </div>

        <!-- Total -->

        <div class="stat">

            <i class="fas fa-list-ol fa-2x"></i>

            <h2>

                <?= count($questions) ?>

            </h2>

            <p>

                Total Questions

            </p>

        </div>

    </div>

</div>

<!-- ======================================================
     Performance Badge
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-medal"></i>

        Performance Rating

    </h2>

    <div class="result-card">

        <?php

        if($score >= 90){

            $badgeClass = "badge-excellent";

        }

        elseif($score >= 75){

            $badgeClass = "badge-good";

        }

        elseif($score >= 60){

            $badgeClass = "badge-average";

        }

        else{

            $badgeClass = "badge-poor";

        }

        ?>

        <div class="<?= $badgeClass; ?>">

            <?= htmlspecialchars($badge); ?>

        </div>

        <p class="section-description">

            <?php

            if($score >= 90){

                echo "Outstanding performance! You have an excellent understanding of the subject.";

            }

            elseif($score >= 75){

                echo "Very good work! Keep practicing to achieve even higher scores.";

            }

            elseif($score >= 60){

                echo "Good effort! Review the incorrect answers to improve your understanding.";

            }

            else{

                echo "Keep practicing. Review the explanations carefully and try another quiz.";

            }

            ?>

        </p>

    </div>

</div>

<!-- ======================================================
     Review Answers
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-list-check"></i>

        Review Your Answers

    </h2>

    <p class="section-description">

        Review every question, compare your answer with the correct answer,
        and learn from your mistakes.

    </p>

</div>

<?php foreach($questions as $index => $question): ?>

<?php

$status = $question["status"];

$userAnswer = $question["selected"];

$correctAnswer = $question["correct"];

?>

<div class="review-card <?= $status ? 'correct-card' : 'wrong-card'; ?>">

    <div class="review-header">

        <h3>

            Question <?= $index + 1; ?>

        </h3>

        <?php if($status): ?>

            <span class="status correct-status">

                ✔ Correct

            </span>

        <?php else: ?>

            <span class="status wrong-status">

                ✘ Wrong

            </span>

        <?php endif; ?>

    </div>

    <div class="review-question">

        <?= htmlspecialchars($question["question"]); ?>

    </div>

    <table class="review-table">

        <tr>

            <th>

                Your Answer

            </th>

            <td>

                <?= $userAnswer == "" ? "Not Answered" : htmlspecialchars($userAnswer); ?>

            </td>

        </tr>

        <tr>

            <th>

                Correct Answer

            </th>

            <td>

                <?= htmlspecialchars($correctAnswer); ?>

            </td>

        </tr>

    </table>

</div>

<?php endforeach; ?>

<!-- ======================================================
     Question Explanations
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-book-open"></i>

        Detailed Explanations

    </h2>

    <p class="section-description">

        Read the explanation for each question to strengthen your understanding
        of the topic.

    </p>

</div>

<?php foreach($questions as $index => $question): ?>

<div class="explanation-card">

    <div class="explanation-header">

        <h3>

            Question <?= $index + 1; ?>

        </h3>

    </div>

    <div class="explanation-question">

        <?= htmlspecialchars($question["question"]); ?>

    </div>

    <div class="answer-summary">

        <p>

            <strong>Your Answer:</strong>

            <?= $question["selected"] == ""
                ? "Not Answered"
                : htmlspecialchars($question["selected"]); ?>

        </p>

        <p>

            <strong>Correct Answer:</strong>

            <?= htmlspecialchars($question["correct"]); ?>

        </p>

    </div>

    <div class="explanation-box">

        <h4>

            <i class="fas fa-lightbulb"></i>

            Explanation

        </h4>

        <p>

            <?= nl2br(htmlspecialchars($question["explanation"])); ?>

        </p>

    </div>

</div>

<?php endforeach; ?>

<!-- ======================================================
     Action Buttons
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-gears"></i>

        Next Actions

    </h2>

    <p class="section-description">

        Choose what you would like to do next.

    </p>

    <div class="action-buttons">

        <!-- Dashboard -->

        <a
            href="dashboard.php"
            class="btn">

            <i class="fas fa-house"></i>

            Dashboard

        </a>

        <!-- Generate Quiz -->

        <a
            href="quiz.php"
            class="btn">

            <i class="fas fa-plus-circle"></i>

            Generate New Quiz

        </a>

        <!-- Reports -->

        <a
            href="report.php"
            class="btn">

            <i class="fas fa-chart-column"></i>

            View Reports

        </a>

        <!-- Print -->

        <button

            type="button"

            class="btn"

            onclick="window.print();">

            <i class="fas fa-print"></i>

            Print Result

        </button>

    </div>

</div>