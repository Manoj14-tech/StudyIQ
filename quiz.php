<?php
require_once "php/session_check.php";

$first_name = htmlspecialchars($_SESSION["first_name"] ?? "User");

// Success & Error Messages
$success = $_SESSION["success"] ?? "";
$error = $_SESSION["error"] ?? "";

// Clear messages
unset($_SESSION["success"]);
unset($_SESSION["error"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Generate Quiz | StudyIQ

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

Generate Quiz

</h2>

<div class="user">

Welcome,

<strong>

<?= ucfirst($first_name); ?>

</strong>

👋

</div>

</div>

<div class="content">

<?php if (!empty($success)): ?>

<div class="success fade">

    <?= htmlspecialchars($success); ?>

</div>

<?php endif; ?>

<?php if (!empty($error)): ?>

<div class="error fade">

    <?= htmlspecialchars($error); ?>

</div>

<?php endif; ?>

<!-- ======================================================
     Welcome Card
====================================================== -->

<div class="card fade">

    <h2>
        <i class="fas fa-robot"></i>
        AI Quiz Generator
    </h2>

    <p class="section-description">

        Welcome
        <strong><?= ucfirst($first_name); ?></strong> 👋

    </p>

    <p>

        Generate intelligent quizzes from your study material using AI.

        Upload your notes or paste your syllabus, choose the difficulty,
        select the number of questions, and let StudyIQ generate a
        personalized quiz within seconds.

    </p>

</div>

<!-- ======================================================
     Quiz Generation Form
====================================================== -->

<form

id="quizForm"

action="php/upload.php"

method="POST"

enctype="multipart/form-data"

>

<div class="card fade">

<h2>

<i class="fas fa-upload"></i>

Upload Study Material

</h2>

<p class="section-description">

Upload your study material in any of the supported formats.

</p>

<label for="study_file">

Choose File

</label>

<input

type="file"

id="study_file"

name="study_file"

accept=".pdf,.doc,.docx,.txt"

>

<small>

Supported formats:

<strong>

PDF, DOC, DOCX, TXT

</strong>

(Maximum 100 MB)

</small>

<br><br>

<div class="grid">

<div class="stat">

<i class="fas fa-file-pdf fa-2x"></i>

<h3>PDF</h3>

<p>Lecture Notes</p>

</div>

<div class="stat">

<i class="fas fa-file-word fa-2x"></i>

<h3>DOCX</h3>

<p>Study Documents</p>

</div>

<div class="stat">

<i class="fas fa-file-lines fa-2x"></i>

<h3>TXT</h3>

<p>Plain Notes</p>

</div>

<div class="stat">

<i class="fas fa-book fa-2x"></i>

<h3>Syllabus</h3>

<p>Course Outline</p>

</div>

</div>

</div>

<!-- ======================================================
     Paste Study Notes
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-clipboard"></i>

        Paste Study Notes

    </h2>

    <p class="section-description">

        If you don't want to upload a file, simply paste your study
        material below. The AI will analyze the text and generate quiz
        questions from it.

    </p>

    <label for="study_text">

        Study Material

    </label>

    <textarea

        id="study_text"

        name="study_text"

        rows="14"

        maxlength="200000"

        placeholder="Paste your syllabus, lecture notes, study material or textbook content here..."></textarea>

    <div class="grid">

        <div class="stat">

            <h3>

                <span id="charCount">0</span>

            </h3>

            <p>

                Characters

            </p>

        </div>

        <div class="stat">

            <h3>

                200,000

            </h3>

            <p>

                Maximum Characters

            </p>

        </div>

    </div>

</div>

<!-- ======================================================
     Tips for Better Quiz Generation
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-lightbulb"></i>

        Tips for Better Quiz Generation

    </h2>

    <ul>

        <li>

            Upload complete notes instead of short points.

        </li>

        <li>

            Include chapter titles and headings.

        </li>

        <li>

            Avoid scanned images inside PDFs whenever possible.

        </li>

        <li>

            Use clean, readable text without unnecessary symbols.

        </li>

        <li>

            Larger study material generally produces more accurate quizzes.

        </li>

        <li>

            Groq AI generates questions only from the content you provide.

        </li>

    </ul>

</div>

<!-- ======================================================
     Quiz Settings
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-sliders"></i>

        Quiz Settings

    </h2>

    <p class="section-description">

        Select the quiz difficulty and the number of questions you want
        the AI to generate.

    </p>

    <div class="grid">

        <!-- Difficulty -->

        <div>

            <label for="difficulty">

                Difficulty Level

            </label>

            <select
                id="difficulty"
                name="difficulty"
                required>

                <option value="">Select Difficulty</option>

                <option value="Easy">

                    Easy

                </option>

                <option value="Medium" selected>

                    Medium

                </option>

                <option value="Hard">

                    Hard

                </option>

            </select>

            <small>

                Easy → Basic Questions

                <br>

                Medium → Moderate Difficulty

                <br>

                Hard → Advanced Questions

            </small>

        </div>


        <!-- Question Count -->

        <div>

            <label for="question_count">

                Number of Questions

            </label>

            <select
                id="question_count"
                name="question_count"
                required>

                <option value="5">

                    5 Questions

                </option>

                <option value="10" selected>

                    10 Questions

                </option>

                <option value="15">

                    15 Questions

                </option>

                <option value="20">

                    20 Questions

                </option>

            </select>

            <small>

                More questions require slightly longer AI processing time.

            </small>

        </div>

    </div>

</div>


<!-- ======================================================
     Quiz Preview
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-eye"></i>

        Quiz Preview

    </h2>

    <br>

    <div class="grid">

        <div class="stat">

            <i class="fas fa-brain fa-2x"></i>

            <h3 id="previewDifficulty">

                Medium

            </h3>

            <p>

                Selected Difficulty

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-list-ol fa-2x"></i>

            <h3 id="previewQuestions">

                10

            </h3>

            <p>

                Questions

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-robot fa-2x"></i>

            <h3>

                Groq AI

            </h3>

            <p>

                AI Engine

            </p>

        </div>

    </div>

</div>

<!-- ======================================================
     AI Information
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-robot"></i>

        AI Quiz Generator

    </h2>

    <p class="section-description">

        StudyIQ uses Artificial Intelligence to generate quiz questions
        directly from your uploaded study material.

    </p>

    <div class="grid">

        <div class="stat">

            <i class="fas fa-file-upload fa-2x"></i>

            <h3>

                Upload Notes

            </h3>

            <p>

                Upload PDF, DOC, DOCX or TXT files.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-brain fa-2x"></i>

            <h3>

                AI Analysis

            </h3>

            <p>

                AI analyzes your study material before generating questions.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-list-check fa-2x"></i>

            <h3>

                MCQ Generation

            </h3>

            <p>

                Multiple-choice questions are created automatically.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-chart-line fa-2x"></i>

            <h3>

                Performance Report

            </h3>

            <p>

                Track your learning progress through quiz reports.

            </p>

        </div>

    </div>

</div>

<!-- ======================================================
     Quiz Generation Workflow
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-gears"></i>

        How StudyIQ Works

    </h2>

    <div class="grid">

        <div class="stat">

            <h2>

                1️⃣

            </h2>

            <h3>

                Upload

            </h3>

            <p>

                Upload study material or paste your notes.

            </p>

        </div>

        <div class="stat">

            <h2>

                2️⃣

            </h2>

            <h3>

                Analyze

            </h3>

            <p>

                AI extracts important concepts from your content.

            </p>

        </div>

        <div class="stat">

            <h2>

                3️⃣

            </h2>

            <h3>

                Generate

            </h3>

            <p>

                AI prepares quiz questions based on the selected difficulty.

            </p>

        </div>

        <div class="stat">

            <h2>

                4️⃣

            </h2>

            <h3>

                Practice

            </h3>

            <p>

                Attempt the quiz and improve your knowledge.

            </p>

        </div>

    </div>

</div>

<!-- ======================================================
     Instructions
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-circle-info"></i>

        Instructions

    </h2>

    <ul>

        <li>
            Upload a PDF, DOC, DOCX or TXT file, or paste your study material.
        </li>

        <li>
            At least one input (file or text) is required.
        </li>

        <li>
            Select your preferred difficulty level.
        </li>

        <li>
            Choose the number of quiz questions.
        </li>

        <li>
            Click <strong>Generate Quiz</strong>.
        </li>

        <li>
            Wait while the AI processes your study material.
        </li>

        <li>
            Read every question carefully before answering.
        </li>

        <li>
            Your quiz results will be saved automatically.
        </li>

        <li>
            You can review previous quizzes from the Reports page.
        </li>

    </ul>

</div>

<!-- ======================================================
     Generate Quiz
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-wand-magic-sparkles"></i>

        Generate AI Quiz

    </h2>

    <p class="section-description">

        Once you've uploaded your study material or pasted your notes,
        click the button below to generate your personalized AI quiz.

    </p>

    <div style="text-align:center; margin-top:25px;">

        <button
            type="submit"
            id="generateBtn"
            class="btn">

            <i class="fas fa-bolt"></i>

            Generate Quiz

        </button>

    </div>

</div>

<!-- ======================================================
     Loading Card
====================================================== -->

<div
class="card fade"
id="loadingCard"
style="display:none;">

    <div style="text-align:center;">

        <div class="spinner"></div>

        <br>

        <h2>

            AI is Generating Your Quiz...

        </h2>

        <p>

            Please wait while StudyIQ analyzes your study material.

        </p>

        <br>

        <div class="progress">

            <div
                class="progress-bar"
                id="loadingBar">

            </div>

        </div>

        <p id="loadingText">

            Preparing AI...

        </p>

    </div>

</div>

</form>

<!-- ======================================================
     Footer
====================================================== -->

</div>
<!-- End Content -->

<?php include "includes/footer.php"; ?>

</div>
<!-- End Main -->

<script src="js/script.js"></script>

</body>

</html>