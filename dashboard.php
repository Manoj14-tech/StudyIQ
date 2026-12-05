<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "php/session_check.php";
require_once "php/config.php";

/*
|--------------------------------------------------------------------------
| Logged-in User
|--------------------------------------------------------------------------
*/

$user_id = $_SESSION["user_id"] ?? 0;
$first_name = htmlspecialchars($_SESSION["first_name"] ?? "User");

/*
|--------------------------------------------------------------------------
| Dashboard Statistics
|--------------------------------------------------------------------------
*/

// Total Quizzes
$totalQuiz = 0;

$stmt = $conn->prepare("
SELECT COUNT(*) 
FROM quiz_history
WHERE user_id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt->bind_result($totalQuiz);
$stmt->fetch();

$stmt->close();

// Highest Score

$highestScore = 0;

$stmt = $conn->prepare("
SELECT IFNULL(MAX(score),0)
FROM quiz_history
WHERE user_id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt->bind_result($highestScore);
$stmt->fetch();

$stmt->close();

// Average Score

$averageScore = 0;

$stmt = $conn->prepare("
SELECT IFNULL(ROUND(AVG(score)),0)
FROM quiz_history
WHERE user_id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt->bind_result($averageScore);
$stmt->fetch();

$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Dashboard | StudyIQ

</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main" id="main">

<!-- ==========================
        TOPBAR
=========================== -->

<div class="topbar">

<div class="topbar-left">

<h2>

Dashboard

</h2>

</div>

<div class="topbar-right">

<div class="user">

<div class="user-avatar">

</div>

<div>

<h4>

<?= ucfirst($first_name); ?>

</h4>

<p>

Welcome Back 👋

</p>

</div>

</div>

</div>

</div>

<!-- ==========================
        CONTENT
=========================== -->

<div class="content">

<!-- ======================================================
     Welcome Card
====================================================== -->

<div class="welcome-card">

<h2>

Welcome to StudyIQ AI Quiz Generator

</h2>

<div class="welcome-divider"></div>

<h3>

Hello <span><?= htmlspecialchars($first_name) ?></span> 👋

</h3>

<p>

Welcome back! Generate AI-powered quizzes from your study materials,
improve your knowledge, and monitor your learning progress using
interactive reports.

</p>

</div>


<!-- ======================================================
     Dashboard Statistics
====================================================== -->

<div class="stats-grid">

<div class="stat-card">

<div class="icon">

<i class="fas fa-file-alt"></i>

</div>

<h2><?= $totalQuiz ?></h2>

<h4>Total Quizzes</h4>

<p>Quizzes Attempted</p>

</div>

<div class="stat-card">

<div class="icon">

<i class="fas fa-trophy"></i>

</div>

<h2><?= $highestScore ?>%</h2>

<h4>Highest Score</h4>

<p>Best Performance</p>

</div>

<div class="stat-card">

<div class="icon">

<i class="fas fa-chart-line"></i>

</div>

<h2><?= $averageScore ?>%</h2>

<h4>Average Score</h4>

<p>Overall Progress</p>

</div>

<div class="stat-card keep-learning">

<div class="icon">

<i class="fas fa-graduation-cap"></i>

</div>

<h2>📚 </h2>

<h4>Keep Learning</h4>

<p>Practice Daily</p>

</div>

</div>

<!-- ======================================================
     Today's Progress
====================================================== -->

<div class="progress-card">

<h2>Today's Learning Progress</h2>

<p>

Track your overall performance based on the quizzes you have attempted.

</p>

<div class="progress-header">

<h3>Average Score</h3>

<span><?= $averageScore ?>%</span>

</div>

<div class="progress">

<div
class="progress-bar"
style="width: <?= $averageScore ?>%;">

</div>

</div>

<div class="progress-message">

<?php

if($averageScore>=80){

echo "🎉 Excellent! Keep up the great work.";

}elseif($averageScore>=60){

echo "👍 Good progress! Practice more to improve.";

}else{

echo "📚 Keep learning! Attempt more quizzes to improve your score.";

}

?>

</div>

</div>

<!-- ======================================================
     Quick Actions
====================================================== -->

<div class="quick-actions">

<h2>Quick Actions</h2>

<p>

Quickly access the most frequently used features of StudyIQ.

</p>

<div class="action-grid">

<div class="action-card">

<i class="fas fa-file-circle-plus"></i>

<h3>Generate Quiz</h3>

<p>

Upload your study material and generate AI-powered quizzes instantly.

</p>

<a href="quiz.php" class="btn">

Open

</a>

</div>

<div class="action-card">

<i class="fas fa-chart-column"></i>

<h3>Quiz Reports</h3>

<p>

View quiz history, scores and performance analysis.

</p>

<a href="report.php" class="btn">

View Reports

</a>

</div>

<div class="action-card">

<i class="fas fa-user-gear"></i>

<h3>My Profile</h3>

<p>

Update your account information and manage your profile.

</p>

<a href="profile.php" class="btn">

Open Profile

</a>

</div>

<div class="action-card">

<i class="fas fa-right-from-bracket"></i>

<h3>Logout</h3>

<p>

Securely sign out from your StudyIQ account.

</p>

<a href="php/logout.php" class="btn">

Logout

</a>

</div>

</div>

</div>

<!-- ======================================================
     Performance Overview
====================================================== -->

<div class="card fade">

    <h2>
        Performance Overview
    </h2>

    <br>

    <div class="grid">

        <div class="stat">

            <i class="fas fa-book-open fa-2x"></i>

            <h3 style="margin-top:15px;">
                Study Material
            </h3>

            <p>
                Upload notes in PDF, DOCX or TXT format.
            </p>

        </div>

        <div class="stat">

            <i class="fas fa-brain fa-2x"></i>

            <h3 style="margin-top:15px;">
                AI Quiz
            </h3>

            <p>
                Generate intelligent quizzes using Groq AI.
            </p>

        </div>

        <div class="stat">

            <i class="fas fa-medal fa-2x"></i>

            <h3 style="margin-top:15px;">
                Improve Score
            </h3>

            <p>
                Practice regularly to improve your performance.
            </p>

        </div>

        <div class="stat">

            <i class="fas fa-chart-pie fa-2x"></i>

            <h3 style="margin-top:15px;">
                Analytics
            </h3>

            <p>
                Monitor your quiz history and overall progress.
            </p>

        </div>

    </div>

</div>

<!-- ==========================================================
                    RECENT QUIZ HISTORY
=========================================================== -->

<div class="history-section">

<div class="history-header">

<h2>

<i class="fas fa-clock-rotate-left"></i>

Recent Quiz History

</h2>

<a href="report.php" class="btn">

View All

</a>

</div>

<div class="history-table">

<table>

<thead>

<tr>

<th>#</th>

<th>Topic</th>

<th>Difficulty</th>

<th>Score</th>

<th>Date</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$stmt = $conn->prepare("

SELECT

topic,

difficulty,

score,

created_at

FROM quiz_history

WHERE user_id=?

ORDER BY created_at DESC

LIMIT 5

");

$stmt->bind_param("i",$user_id);

$stmt->execute();

$result = $stmt->get_result();

$sl=1;

if($result->num_rows>0):

while($row=$result->fetch_assoc()):

?>

<tr>

<td>

<?= $sl++; ?>

</td>

<td>

<?= htmlspecialchars($row["topic"]); ?>

</td>

<td>

<span class="difficulty <?= strtolower($row["difficulty"]); ?>">

<?= htmlspecialchars($row["difficulty"]); ?>

</span>

</td>

<td>

<strong>

<?= $row["score"]; ?>%

</strong>

</td>

<td>

<?= date("d M Y",strtotime($row["created_at"])); ?>

</td>

<td>

<?php

if($row["score"]>=80){

echo "<span class='badge success'>Excellent</span>";

}

elseif($row["score"]>=60){

echo "<span class='badge warning'>Good</span>";

}

else{

echo "<span class='badge danger'>Needs Practice</span>";

}

?>

</td>

</tr>

<?php

endwhile;

else:

?>

<tr>

<td colspan="6">

<div class="empty-state">

<i class="fas fa-folder-open"></i>

<h3>

No Quiz History

</h3>

<p>

Generate your first quiz to start tracking progress.

</p>

<a href="quiz.php" class="btn">

Generate Quiz

</a>

</div>

</td>

</tr>

<?php

endif;

$stmt->close();

?>

</tbody>

</table>

</div>

</div>

<!-- ======================================================
     Quiz Performance Summary
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-chart-simple"></i>

        Quiz Performance Summary

    </h2>

    <br>

    <div class="grid">

        <div class="stat">

            <i class="fas fa-star fa-2x"></i>

            <h3>

                <?= $totalQuiz ?>

            </h3>

            <p>

                Quizzes Attempted

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-star fa-2x"></i>

            <h3>

                <?= $highestScore ?>

            </h3>

            <p>

                Best Score

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-chart-line fa-2x"></i>

            <h3>

               <?= $averageScore ?>

            </h3>

            <p>

                Average Score

            </p>

        </div>

    </div>

</div>

<!-- ======================================================
     Learning Tips
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-lightbulb"></i>

        Smart Learning Tips

    </h2>

    <br>

    <div class="grid">

        <div class="stat">

            <i class="fas fa-book-reader fa-2x"></i>

            <h3>Study Daily</h3>

            <p>

                Spend at least 30–60 minutes every day revising your study material.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-brain fa-2x"></i>

            <h3>Practice More</h3>

            <p>

                Attempt AI-generated quizzes regularly to improve retention.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-chart-line fa-2x"></i>

            <h3>Track Progress</h3>

            <p>

                Review your quiz reports and identify weak topics.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-trophy fa-2x"></i>

            <h3>Improve Score</h3>

            <p>

                Try to beat your highest score every time you take a quiz.

            </p>

        </div>

    </div>

</div>


<!-- ======================================================
     AI Features
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-robot"></i>

        AI Features

    </h2>

    <br>

    <div class="grid">

        <div class="stat">

            <i class="fas fa-file-upload fa-2x"></i>

            <h3>Upload Notes</h3>

            <p>

                Upload PDF, DOC, DOCX or TXT files.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-wand-magic-sparkles fa-2x"></i>

            <h3>AI Quiz</h3>

            <p>

                Generate quizzes automatically using Groq AI.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-stopwatch fa-2x"></i>

            <h3>Timed Quiz</h3>

            <p>

                Improve your speed with quiz timer support.

            </p>

        </div>

        <div class="stat">

            <i class="fas fa-chart-pie fa-2x"></i>

            <h3>Analytics</h3>

            <p>

                Monitor your learning progress using reports.

            </p>

        </div>

    </div>

</div>


<!-- ======================================================
     Motivation Section
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-bullseye"></i>

        Daily Motivation

    </h2>

    <br>

    <blockquote
        style="
        border-left:5px solid #4f46e5;
        padding-left:20px;
        font-size:18px;
        color:#555;
        ">

        "Success doesn't come from what you do occasionally.

        It comes from what you do consistently."

    </blockquote>

</div>


<!-- ======================================================
     StudyIQ Summary
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-circle-info"></i>

        About StudyIQ AI Quiz Generator

    </h2>

    <br>

    <p>

        StudyIQ AI Quiz Generator helps students prepare smarter by
        automatically creating quizzes from uploaded study material
        using Artificial Intelligence.

    </p>

    <br>

    <div class="grid">

        <div class="stat">

            <h2>

                🤖

            </h2>

            <p>

                AI Powered

            </p>

        </div>

        <div class="stat">

            <h2>

                📚

            </h2>

            <p>

                Smart Learning

            </p>

        </div>

        <div class="stat">

            <h2>

                📊

            </h2>

            <p>

                Performance Tracking

            </p>

        </div>

        <div class="stat">

            <h2>

                🏆

            </h2>

            <p>

                Better Results

            </p>

        </div>

    </div>

</div>

</div>
<!-- End Content -->

<?php include "includes/footer.php"; ?>

</div>
<!-- End Main -->

<script src="js/script.js"></script>

</body>

</html>