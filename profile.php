<?php

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require_once "php/session_check.php";
require_once "php/config.php";

/* ==========================================
   Logged In User
========================================== */

$user_id = $_SESSION["user_id"];

/* ==========================================
   Get User Details
========================================== */

$stmt = $conn->prepare("

SELECT

first_name,
last_name,
email,
phone,
profile_photo,
created_at

FROM users

WHERE id=?

LIMIT 1

");

$stmt->bind_param("i",$user_id);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0){

    header("Location: dashboard.php");
    exit();

}

$user = $result->fetch_assoc();

$stmt->close();

/* ==========================================
   User Statistics
========================================== */

$stmt = $conn->prepare("

SELECT

COUNT(*) totalQuiz,

MAX(score) highestScore,

AVG(score) averageScore

FROM quiz_history

WHERE user_id=?

");

$stmt->bind_param("i",$user_id);

$stmt->execute();

$stats = $stmt->get_result()->fetch_assoc();

$stmt->close();

$totalQuiz = (int)($stats["totalQuiz"] ?? 0);

$highestScore = (int)($stats["highestScore"] ?? 0);

$averageScore = round($stats["averageScore"] ?? 0);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

My Profile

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

My Profile

</h2>

<div>

Welcome,

<strong>

<?= htmlspecialchars($user["first_name"]); ?>

</strong>

</div>

</div>

<div class="content">

<!-- ======================================================
     Profile Card
====================================================== -->

<div class="card fade profile-card">

<div class="profile-header">

<div class="profile-image">

<?php

$photo = !empty($user["profile_photo"])
    ? "uploads/profile/".$user["profile_photo"]
    : "images/default-user.png";

?>

<form
action="php/upload_profile.php"
method="POST"
enctype="multipart/form-data"
id="uploadForm">

<input
type="file"
id="profilePhoto"
name="profile_photo"
accept=".jpg,.jpeg,.png,.webp"
style="display:none;"
onchange="document.getElementById('uploadForm').submit();">

<button
type="button"
class="btn"
onclick="document.getElementById('profilePhoto').click();">

<i class="fas fa-upload"></i>

Upload Photo

</button>

</form>

<img

src="<?= $photo; ?>"

alt="Profile Picture"

class="profile-photo">

</div>

<div class="profile-details">

<h2>

<?= htmlspecialchars($user["first_name"]); ?>

<?= htmlspecialchars($user["last_name"]); ?>

</h2>

<p>

<i class="fas fa-envelope"></i>

<?= htmlspecialchars($user["email"]); ?>

</p>

<p>

<i class="fas fa-phone"></i>

<?= !empty($user["phone"])
? htmlspecialchars($user["phone"])
: "Not Added"; ?>

</p>

<p>

<i class="fas fa-calendar"></i>

Joined

<?= date(

"d M Y",

strtotime($user["created_at"])

); ?>

</p>

</div>

</div>

</div>

<!-- ======================================================
     User Statistics
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-chart-line"></i>

        Learning Statistics

    </h2>

    <p class="section-description">

        Your overall learning performance.

    </p>

    <div class="grid">

        <!-- Total Quizzes -->

        <div class="stat">

            <i class="fas fa-file-circle-check fa-2x"></i>

            <h2>

                <?= $totalQuiz ?>

            </h2>

            <p>

                Total Quizzes

            </p>

        </div>

        <!-- Highest Score -->

        <div class="stat">

            <i class="fas fa-trophy fa-2x"></i>

            <h2 class="correct">

                <?= $highestScore ?>%

            </h2>

            <p>

                Highest Score

            </p>

        </div>

        <!-- Average Score -->

        <div class="stat">

            <i class="fas fa-chart-column fa-2x"></i>

            <h2>

                <?= $averageScore ?>%

            </h2>

            <p>

                Average Score

            </p>

        </div>

        <!-- Member Since -->

        <div class="stat">

            <i class="fas fa-calendar-days fa-2x"></i>

            <h2>

                <?= date("Y", strtotime($user["created_at"])) ?>

            </h2>

            <p>

                Member Since

            </p>

        </div>

    </div>

</div>

<!-- ======================================================
     Performance Progress
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-chart-pie"></i>

        Performance Overview

    </h2>

    <p class="section-description">

        Your average quiz performance.

    </p>

    <div class="progress">

        <div

            class="progress-bar"

            style="width:<?= min($averageScore,100); ?>%;">

        </div>

    </div>

    <br>

    <h3>

        <?= $averageScore ?>%

    </h3>

</div>

<!-- ======================================================
     Personal Information
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-user"></i>

        Personal Information

    </h2>

    <p class="section-description">

        Your account information.

    </p>

    <div class="info-grid">

        <div class="info-item">

            <label>

                First Name

            </label>

            <div class="info-value">

                <?= htmlspecialchars($user["first_name"]); ?>

            </div>

        </div>

        <div class="info-item">

            <label>

                Last Name

            </label>

            <div class="info-value">

                <?= htmlspecialchars($user["last_name"]); ?>

            </div>

        </div>

        <div class="info-item">

            <label>

                Email

            </label>

            <div class="info-value">

                <?= htmlspecialchars($user["email"]); ?>

            </div>

        </div>

        <div class="info-item">

            <label>

                Phone Number

            </label>

            <div class="info-value">

                <?= !empty($user["phone"])
                    ? htmlspecialchars($user["phone"])
                    : "Not Available"; ?>

            </div>

        </div>

        <div class="info-item">

            <label>

                Member Since

            </label>

            <div class="info-value">

                <?= date("d M Y",strtotime($user["created_at"])); ?>

            </div>

        </div>

    </div>

</div>

<!-- ======================================================
     Profile Actions
====================================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-sliders-h"></i>

        Account Actions

    </h2>

    <p class="section-description">

        Manage your StudyIQ account.

    </p>

    <div class="action-buttons">

        <a
        href="edit_profile.php"
        class="btn">

            <i class="fas fa-user-edit"></i>

            Edit Profile

        </a>

        <a
        href="change_password.php"
        class="btn">

            <i class="fas fa-lock"></i>

            Change Password

        </a>

        <a
        href="dashboard.php"
        class="btn">

            <i class="fas fa-home"></i>

            Dashboard

        </a>

        <a
        href="php/logout.php"
        class="btn btn-danger">

            <i class="fas fa-sign-out-alt"></i>

            Logout

        </a>

    </div>

</div>

</div>

<button

id="scrollTop"

class="scroll-top">

<i

class="fas fa-arrow-up"

aria-hidden="true">

</i>

</button>
<!-- End Content -->

<?php include "includes/footer.php"; ?>

</div>
<!-- End Main -->

<script src="js/script.js"></script>

</body>

</html>

<?php

if(isset($conn)){

    $conn->close();

}

?>