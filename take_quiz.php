<?php

require_once "php/session_check.php";
require_once "php/config.php";

/* =========================================
   Logged In User
========================================= */

$user_id = $_SESSION["user_id"];

$first_name = htmlspecialchars(
    $_SESSION["first_name"] ?? "User"
);

/* =========================================
   Fetch Quiz Questions
========================================= */

$stmt = $conn->prepare("

SELECT

id,
question,
option_a,
option_b,
option_c,
option_d,
correct_answer,
explanation

FROM quiz_questions

WHERE user_id=?

ORDER BY id ASC

");

$stmt->bind_param(
    "i",
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

$questions=[];

while($row=$result->fetch_assoc()){

    $questions[]=$row;

}

$stmt->close();

/* =========================================
   Check Questions
========================================= */

if(count($questions)==0){

    header("Location: quiz.php");

    exit();

}

$totalQuestions=count($questions);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width,initial-scale=1.0">

<title>

Take Quiz | StudyIQ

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

Take Quiz

</h2>

<div class="user">

Welcome

<strong>

<?= ucfirst($first_name); ?>

</strong>

👋

</div>

</div>

<div class="content">

<!-- ======================================================
     Quiz Header
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-graduation-cap"></i>

        AI Generated Quiz

    </h2>

    <p class="section-description">

        Read each question carefully before answering.

        Your progress will be saved only after submitting the quiz.

    </p>

</div>

<!-- ======================================================
     Quiz Status
====================================================== -->

<div class="grid">

    <!-- Total Questions -->

    <div class="stat">

        <i class="fas fa-list-ol fa-2x"></i>

        <h2>

            <?= $totalQuestions ?>

        </h2>

        <p>

            Total Questions

        </p>

    </div>

    <!-- Timer -->

    <div class="stat">

        <i class="fas fa-clock fa-2x"></i>

        <h2 id="timer">

		<?= sprintf("%02d:00",15); ?>

		</h2>

        <p>

            Time Remaining

        </p>

    </div>

    <!-- Progress -->

    <div class="stat">

        <i class="fas fa-chart-simple fa-2x"></i>

        <h2 id="progressText">

            0%

        </h2>

        <p>

            Quiz Progress

        </p>

    </div>

</div>

<!-- ======================================================
     Progress Bar
====================================================== -->

<div class="card fade">

    <h2>

        Quiz Progress

    </h2>

    <div class="progress">

        <div

		class="progress-bar"
	
		id="progressBar">

		</div>

    </div>

</div>

<!-- ======================================================
     Quiz Form
====================================================== -->

<form

id="quizForm"

action="php/submit_quiz.php"

method="POST">

<input

type="hidden"

name="total_questions"

value="<?= $totalQuestions ?>">

<input
type="hidden"
id="time_taken"
name="time_taken"
value="0">

<!-- ======================================================
     Question Container
====================================================== -->

<div id="quizContainer">

<?php foreach($questions as $index => $question): ?>

<div

class="question-card"

id="question<?= $index; ?>"

<?php if($index!=0): ?>

style="display:none;"

<?php endif; ?>

>

<!-- Question Number -->

<h3>

Question

<?= ($index+1); ?>

of

<?= $totalQuestions; ?>

</h3>

<!-- Question -->

<h2 style="margin:20px 0;">

<?= htmlspecialchars($question["question"]); ?>

</h2>

<!-- Hidden Question ID -->

<input

type="hidden"

name="question_id[]"

value="<?= $question["id"]; ?>">

<!-- ==========================
     Options
========================== -->

<label class="option">

<input

type="radio"

name="answer[<?= $question["id"]; ?>]"

value="A">

A.

<?= htmlspecialchars($question["option_a"]); ?>

</label>

<label class="option">

<input

type="radio"

name="answer[<?= $question["id"]; ?>]"

value="B">

B.

<?= htmlspecialchars($question["option_b"]); ?>

</label>

<label class="option">

<input

type="radio"

name="answer[<?= $question["id"]; ?>]"

value="C">

C.

<?= htmlspecialchars($question["option_c"]); ?>

</label>

<label class="option">

<input

type="radio"

name="answer[<?= $question["id"]; ?>]"

value="D">

D.

<?= htmlspecialchars($question["option_d"]); ?>

</label>

</div>

<?php endforeach; ?>

</div>

<!-- ======================================================
     Navigation Buttons
====================================================== -->

<div class="card fade">

    <div class="navigation-buttons">

        <button
            type="button"
            class="btn"
            id="prevBtn">

            <i class="fas fa-arrow-left"></i>

            Previous

        </button>

        <button
            type="button"
            class="btn"
            id="nextBtn">

            Next

            <i class="fas fa-arrow-right"></i>

        </button>

    </div>

</div>

<!-- ======================================================
     Question Palette
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-list-ol"></i>

        Question Palette

    </h2>

    <p class="section-description">

        Click any question number to jump directly to that question.

    </p>

    <div class="question-palette">

        <?php for($i=0;$i<$totalQuestions;$i++): ?>

            <button

                type="button"

                class="palette-btn <?= $i==0 ? 'active-question' : '' ?>"

                data-question="<?= $i ?>">

                <?= $i+1 ?>

            </button>

        <?php endfor; ?>

    </div>

</div>

<!-- ======================================================
     Submit Quiz
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-paper-plane"></i>

        Submit Quiz

    </h2>

    <p class="section-description">

        Make sure you have answered all questions before submitting.
        You can still submit even if some questions are unanswered.

    </p>

    <div class="navigation-buttons">

        <button
            type="button"
            class="btn btn-danger"
            id="submitQuiz">

            <i class="fas fa-check-circle"></i>

            Submit Quiz

        </button>

    </div>

</div>

<!-- ======================================================
     Submitting Quiz
====================================================== -->

<div
class="card hidden loading-card"
id="submitLoading">

    <div class="spinner"></div>

    <h2>

        Submitting Quiz...

    </h2>

    <p>

        Please wait while your answers are being saved.

    </p>

</div>

</div>

</form>

</div>

<?php include "includes/footer.php"; ?>

<script src="js/script.js"></script>

</body>

</html>