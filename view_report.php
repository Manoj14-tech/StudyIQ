<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "php/session_check.php";
require_once "php/config.php";

if (!isset($_GET['id'])) {
    header("Location: report.php");
    exit();
}

$report_id = (int)$_GET['id'];
$user_id   = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT *
    FROM quiz_history
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param("ii", $report_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Report not found.");
}

$row = $result->fetch_assoc();
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>View Report</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h2>

<i class="fas fa-file-alt"></i>

Quiz Report

</h2>

</div>

<div class="content">

<div class="card">

<h2><?= htmlspecialchars($row['topic']); ?></h2>

<hr>

<p><strong>Score :</strong> <?= $row['score']; ?>%</p>

<p><strong>Total Questions :</strong> <?= $row['total_questions']; ?></p>

<p><strong>Correct Answers :</strong> <?= $row['correct_answers']; ?></p>

<p><strong>Wrong Answers :</strong> <?= $row['wrong_answers']; ?></p>

<p><strong>Difficulty :</strong> <?= htmlspecialchars($row['difficulty']); ?></p>

<p><strong>Time Taken :</strong> <?= $row['time_taken']; ?> seconds</p>

<p><strong>Date :</strong>

<?= date("d M Y h:i A", strtotime($row['created_at'])); ?>

</p>

<br>

<a href="report.php" class="btn">

<i class="fas fa-arrow-left"></i>

Back to Reports

</a>

</div>

</div>

</div>

</body>

</html>