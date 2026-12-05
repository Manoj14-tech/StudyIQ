<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "php/config.php";
require_once "php/session_check.php";

/* ==========================================
   Logged In User
========================================== */

$user_id = $_SESSION['user_id'];
$first_name = $_SESSION['first_name'] ?? 'User';

/* ==========================================
   Search & Filter
========================================== */

$search = trim($_GET['search'] ?? '');
$difficulty = trim($_GET['difficulty'] ?? '');

$where = "WHERE user_id=?";
$params = [$user_id];
$types = "i";

if($search != ""){
    $where .= " AND topic LIKE ?";
    $params[] = "%".$search."%";
    $types .= "s";
}

if($difficulty != ""){
    $where .= " AND difficulty=?";
    $params[] = $difficulty;
    $types .= "s";
}

/* ==========================================
   Statistics
========================================== */

$statsQuery = "
SELECT
COUNT(*) totalQuiz,
IFNULL(MAX(score),0) highestScore,
IFNULL(AVG(score),0) averageScore,
MAX(created_at) latestQuiz
FROM quiz_history
WHERE user_id=?";

$stmt = $conn->prepare($statsQuery);
$stmt->bind_param("i",$user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

$totalQuiz = $stats['totalQuiz'];
$highestScore = $stats['highestScore'];
$averageScore = round($stats['averageScore']);
$latestQuiz = $stats['latestQuiz'];

/* ==========================================
   Pagination
========================================== */

$recordsPerPage = 10;

$page = isset($_GET['page'])
? max(1,(int)$_GET['page'])
:1;

$offset = ($page-1)*$recordsPerPage;

/* ==========================================
   Count Records
========================================== */

$countQuery = "
SELECT COUNT(*) total
FROM quiz_history
$where
";

$stmt = $conn->prepare($countQuery);

$stmt->bind_param($types,...$params);

$stmt->execute();

$totalRecords = $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();

$totalPages = ceil($totalRecords/$recordsPerPage);

/* ==========================================
   Quiz History
========================================== */

$query = "
SELECT
id,
topic,
score,
difficulty,
created_at
FROM quiz_history
$where
ORDER BY created_at DESC
LIMIT ?,?
";

$stmt = $conn->prepare($query);

$bindTypes = $types."ii";

$bindValues = $params;

$bindValues[] = $offset;
$bindValues[] = $recordsPerPage;

$stmt->bind_param(
    $bindTypes,
    ...$bindValues
);

$stmt->execute();

$result = $stmt->get_result();

/* ==========================================
   Chart Data
========================================== */

$chartStmt = $conn->prepare("
SELECT
DATE(created_at) quiz_date,
score
FROM quiz_history
WHERE user_id=?
ORDER BY created_at ASC
");

$chartStmt->bind_param("i",$user_id);

$chartStmt->execute();

$chartResult = $chartStmt->get_result();

$chartLabels = [];
$chartScores = [];

while($row = $chartResult->fetch_assoc()){

    $chartLabels[] = date(
        "d M",
        strtotime($row['quiz_date'])
    );

    $chartScores[] = (int)$row['score'];

}

$chartStmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Reports | StudyIQ</title>

    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<!-- ==============================
     Sidebar
============================== -->

<?php include "includes/sidebar.php"; ?>

<!-- ==============================
     Main Container
============================== -->

<div class="main">

<!-- ==============================
     Top Bar
============================== -->

<div class="topbar">

    <h2>

        <i class="fas fa-chart-line"></i>

        Reports

    </h2>

    <div class="user">

        Welcome,

        <strong>

            <?= htmlspecialchars(ucfirst($first_name)); ?>

        </strong>

        👋

    </div>

</div>

<!-- ==============================
     Content
============================== -->

<div class="content">

<!-- ==============================
     Welcome Card
============================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-chart-pie"></i>

        Performance Dashboard

    </h2>

    <p class="section-description">

        Welcome to your StudyIQ report dashboard.
        Here you can monitor your quiz performance,
        search previous quizzes,
        and analyze your learning progress.

    </p>

</div>

<!-- ==============================
     Statistics Cards
============================== -->

<div class="grid">

    <!-- Total Quiz -->

    <div class="stat fade">

        <i class="fas fa-file-circle-check fa-2x"></i>

        <h2>

            <?= $totalQuiz ?>

        </h2>

        <p>

            Total Quizzes

        </p>

    </div>

    <!-- Highest Score -->

    <div class="stat fade">

        <i class="fas fa-trophy fa-2x"></i>

        <h2 class="correct">

            <?= $highestScore ?>%

        </h2>

        <p>

            Highest Score

        </p>

    </div>

    <!-- Average Score -->

    <div class="stat fade">

        <i class="fas fa-chart-column fa-2x"></i>

        <h2>

            <?= $averageScore ?>%

        </h2>

        <p>

            Average Score

        </p>

    </div>

    <!-- Latest Quiz -->

    <div class="stat fade">

        <i class="fas fa-calendar-days fa-2x"></i>

        <h2>

            <?php

            if(!empty($latestQuiz)){

                echo date("d M Y",strtotime($latestQuiz));

            }else{

                echo "--";

            }

            ?>

        </h2>

        <p>

            Latest Quiz

        </p>

    </div>

</div>

<!-- ==============================
     Overall Performance
============================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-award"></i>

        Overall Performance

    </h2>

    <p class="section-description">

        Your overall performance based on completed quizzes.

    </p>

    <div class="progress">

        <div class="progress-bar"

             style="width:<?= min($averageScore,100); ?>%">

        </div>

    </div>

    <br>

    <?php

    if($averageScore >= 90){

        echo '<span class="badge-excellent">Excellent Performance</span>';

    }

    elseif($averageScore >= 75){

        echo '<span class="badge-good">Very Good Performance</span>';

    }

    elseif($averageScore >= 60){

        echo '<span class="badge-average">Good Performance</span>';

    }

    else{

        echo '<span class="badge-poor">Needs Improvement</span>';

    }

    ?>

</div>

<!-- ==========================================
     Search & Filter
========================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-filter"></i>

        Search & Filter Reports

    </h2>

    <p class="section-description">

        Search quizzes by topic or filter them by difficulty.

    </p>

    <form method="GET" action="report.php">

        <div class="grid">

            <!-- Search -->

            <div class="form-group">

                <label>

                    <i class="fas fa-search"></i>

                    Search Topic

                </label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Enter quiz topic..."
                    value="<?= htmlspecialchars($search); ?>">

            </div>

            <!-- Difficulty -->

            <div class="form-group">

                <label>

                    <i class="fas fa-layer-group"></i>

                    Difficulty

                </label>

                <select
                    name="difficulty"
                    class="form-control">

                    <option value="">All Difficulties</option>

                    <option
                        value="Easy"
                        <?= $difficulty=="Easy" ? "selected" : ""; ?>>

                        Easy

                    </option>

                    <option
                        value="Medium"
                        <?= $difficulty=="Medium" ? "selected" : ""; ?>>

                        Medium

                    </option>

                    <option
                        value="Hard"
                        <?= $difficulty=="Hard" ? "selected" : ""; ?>>

                        Hard

                    </option>

                </select>

            </div>

        </div>

        <br>

        <button
            type="submit"
            class="btn">

            <i class="fas fa-search"></i>

            Search

        </button>

        <a
            href="report.php"
            class="btn btn-secondary">

            <i class="fas fa-rotate-left"></i>

            Reset

        </a>

    </form>

</div>

<!-- ==========================================
     Quick Statistics
========================================== -->

<div class="grid">

    <div class="stat fade">

        <i class="fas fa-file-circle-check fa-2x"></i>

        <h2>

            <?= $totalQuiz ?>

        </h2>

        <p>

            Completed Quizzes

        </p>

    </div>

    <div class="stat fade">

        <i class="fas fa-star fa-2x"></i>

        <h2>

            <?= $highestScore ?>%

        </h2>

        <p>

            Best Score

        </p>

    </div>

    <div class="stat fade">

        <i class="fas fa-chart-line fa-2x"></i>

        <h2>

            <?= $averageScore ?>%

        </h2>

        <p>

            Average Score

        </p>

    </div>

    <div class="stat fade">

        <i class="fas fa-calendar-check fa-2x"></i>

        <h2>

            <?= !empty($latestQuiz) ? date("d M", strtotime($latestQuiz)) : "--"; ?>

        </h2>

        <p>

            Last Quiz

        </p>

    </div>

</div>

<!-- ==========================================
     Search Result Info
========================================== -->

<?php

if($search != "" || $difficulty != ""):

?>

<div class="card fade">

    <p>

        <strong>Current Filter:</strong>

        <?php

        if($search != ""){

            echo "Topic: <strong>".htmlspecialchars($search)."</strong>";

        }

        if($search != "" && $difficulty != ""){

            echo " | ";

        }

        if($difficulty != ""){

            echo "Difficulty: <strong>".htmlspecialchars($difficulty)."</strong>";

        }

        ?>

    </p>

</div>

<?php endif; ?>

<!-- ==========================================
     Quiz History
========================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-history"></i>

        Quiz History

    </h2>

    <p class="section-description">

        View all quizzes you have completed.

    </p>

    <div class="table-responsive">

        <table class="report-table">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Topic</th>

                    <th>Score</th>

                    <th>Difficulty</th>

                    <th>Date</th>

                    <th>Status</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if($result->num_rows > 0):

            $count = $offset + 1;

            while($row = $result->fetch_assoc()):

            ?>

                <tr>

                    <td>

                        <?= $count++; ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($row["topic"]); ?>

                    </td>

                    <td>

                        <strong>

                            <?= $row["score"]; ?>%

                        </strong>

                    </td>

                    <td>

                        <?php

                        $difficultyClass = strtolower($row["difficulty"]);

                        ?>

                        <span class="badge-<?= $difficultyClass; ?>">

                            <?= htmlspecialchars($row["difficulty"]); ?>

                        </span>

                    </td>

                    <td>

                        <?= date(
                            "d M Y",
                            strtotime($row["created_at"])
                        ); ?>

                    </td>

                    <td>

                        <?php

                        if($row["score"] >= 90){

                            echo '<span class="status-badge excellent">

                            Excellent

                            </span>';

                        }

                        elseif($row["score"] >= 75){

                            echo '<span class="status-badge good">

                            Good

                            </span>';

                        }

                        elseif($row["score"] >= 60){

                            echo '<span class="status-badge average">

                            Average

                            </span>';

                        }

                        else{

                            echo '<span class="status-badge poor">

                            Needs Improvement

                            </span>';

                        }

                        ?>

                    </td>

                    <td class="action-buttons">

                        <a

                        href="view_report.php?id=<?= $row["id"]; ?>"

                        class="action-btn view-btn">

                            <i class="fas fa-eye"></i>

                            <span>View</span>

                        </a>

                        <a

                        href="php/delete_report.php?id=<?= $row["id"]; ?>"

                        class="action-btn delete-btn"

                        onclick="return confirm('Are you sure you want to delete this report?');">

                            <i class="fas fa-trash"></i>

                            <span>Delete</span>

                        </a>

                    </td>

                </tr>

            <?php

            endwhile;

            else:

            ?>

                <tr>

                    <td colspan="7">

                        <div class="empty-state">

                            <i class="fas fa-folder-open fa-4x"></i>

                            <h3>

                                No Quiz History Found

                            </h3>

                            <p>

                                You haven't completed any quizzes yet.

                            </p>

                            <br>

                            <a

                            href="quiz.php"

                            class="btn">

                                <i class="fas fa-plus-circle"></i>

                                Generate Your First Quiz

                            </a>

                        </div>

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- ==========================================
     Total Records Information
========================================== -->

<div class="card fade">

    <p>

        <strong>Total Records :</strong>

        <?= $totalRecords; ?>

    </p>

    <p>

        <strong>Current Page :</strong>

        <?= $page; ?>

        /

        <?= max($totalPages,1); ?>

    </p>

</div>

<!-- ==========================================
     Pagination
========================================== -->

<?php if($totalPages > 1): ?>

<div class="pagination">

    <!-- Previous -->

    <?php if($page > 1): ?>

        <a
        href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&difficulty=<?= urlencode($difficulty) ?>">

            <i class="fas fa-angle-left"></i>

            Previous

        </a>

    <?php endif; ?>

    <!-- Page Numbers -->

    <?php for($i=1; $i<=$totalPages; $i++): ?>

        <a
        href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&difficulty=<?= urlencode($difficulty) ?>"
        class="<?= ($i==$page)?'active-page':''; ?>">

            <?= $i ?>

        </a>

    <?php endfor; ?>

    <!-- Next -->

    <?php if($page < $totalPages): ?>

        <a
        href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&difficulty=<?= urlencode($difficulty) ?>">

            Next

            <i class="fas fa-angle-right"></i>

        </a>

    <?php endif; ?>

</div>

<?php endif; ?>


<!-- ==========================================
     Learning Summary
========================================== -->

<div class="card fade">

<h2>

<i class="fas fa-graduation-cap"></i>

Learning Summary

</h2>

<p class="section-description">

Your learning progress based on all completed quizzes.

</p>

<div class="grid">

<div class="stat">

<h2>

<?= $totalQuiz ?>

</h2>

<p>

Total Quizzes

</p>

</div>

<div class="stat">

<h2>

<?= $highestScore ?>%

</h2>

<p>

Highest Score

</p>

</div>

<div class="stat">

<h2>

<?= $averageScore ?>%

</h2>

<p>

Average Score

</p>

</div>

<div class="stat">

<h2>

<?php

if($latestQuiz){

echo date("d M Y",strtotime($latestQuiz));

}else{

echo "--";

}

?>

</h2>

<p>

Latest Quiz

</p>

</div>

</div>

</div>


<!-- ==========================================
     Performance Analysis
========================================== -->

<div class="card fade">

<h2>

<i class="fas fa-chart-pie"></i>

Performance Analysis

</h2>

<?php

if($averageScore>=90){

$color="badge-excellent";

$message="Excellent performance! Keep maintaining your consistency.";

}

elseif($averageScore>=75){

$color="badge-good";

$message="Very Good! You're progressing well.";

}

elseif($averageScore>=60){

$color="badge-average";

$message="Good progress. Practice regularly to improve further.";

}

else{

$color="badge-poor";

$message="Your performance needs improvement. Continue practicing quizzes.";

}

?>

<div class="<?= $color ?>">

<?= $message ?>

</div>

<br>

<div class="progress">

<div

class="progress-bar"

style="width:<?= min($averageScore,100) ?>%;">

</div>

</div>

<br>

<strong>

Overall Performance :

<?= $averageScore ?>%

</strong>

</div>


<!-- ==========================================
     Achievement Cards
========================================== -->

<div class="grid">

<div class="stat fade">

<i class="fas fa-medal fa-2x"></i>

<h2>

<?php

if($highestScore==100){

echo "🏆";

}elseif($highestScore>=90){

echo "🥇";

}elseif($highestScore>=75){

echo "🥈";

}else{

echo "🥉";

}

?>

</h2>

<p>

Achievement

</p>

</div>

<div class="stat fade">

<i class="fas fa-fire fa-2x"></i>

<h2>

<?= $totalQuiz ?>

</h2>

<p>

Quiz Attempts

</p>

</div>

<div class="stat fade">

<i class="fas fa-bullseye fa-2x"></i>

<h2>

<?= $highestScore ?>%

</h2>

<p>

Best Performance

</p>

</div>

<div class="stat fade">

<i class="fas fa-chart-line fa-2x"></i>

<h2>

<?= $averageScore ?>%

</h2>

<p>

Overall Progress

</p>

</div>

</div>

<!-- ==========================================
     Performance Chart
========================================== -->

<div class="card fade">

    <h2>

        <i class="fas fa-chart-line"></i>

        Quiz Performance Trend

    </h2>

    <p class="section-description">

        Your quiz performance over time.

    </p>

    <?php if(count($chartScores) > 0): ?>

        <canvas

            id="performanceChart"

            height="120">

        </canvas>

    <?php else: ?>

        <div class="empty-state">

            <i class="fas fa-chart-line fa-4x"></i>

            <h3>

                No Chart Data Available

            </h3>

            <p>

                Complete at least one quiz to view your performance graph.

            </p>

        </div>

    <?php endif; ?>

</div>

<!-- ==========================================
     Footer
========================================== -->

<?php include "includes/footer.php"; ?>

</div>
<!-- End Content -->

</div>
<!-- End Main -->

<!-- ==========================================
     Scroll To Top Button
========================================== -->

<button

id="scrollTop"

class="scroll-top"

title="Back to Top">

<i class="fas fa-arrow-up"></i>

</button>

<!-- ==========================================
     Chart.js
========================================== -->

<script>

const chartLabels = <?= json_encode($chartLabels); ?>;

const chartScores = <?= json_encode($chartScores); ?>;

const chartCanvas = document.getElementById("performanceChart");

if(chartCanvas){

new Chart(chartCanvas,{

type:"line",

data:{

labels:chartLabels,

datasets:[{

label:"Quiz Score (%)",

data:chartScores,

fill:true,

borderColor:"#4f46e5",

backgroundColor:"rgba(79,70,229,0.15)",

borderWidth:3,

pointRadius:5,

pointHoverRadius:7,

tension:0.35

}]

},

options:{

responsive:true,

maintainAspectRatio:true,

plugins:{

legend:{

display:true,

position:"top"

},

tooltip:{

enabled:true

}

},

scales:{

y:{

beginAtZero:true,

max:100,

ticks:{

stepSize:10

}

},

x:{

grid:{

display:false

}

}

}

}

});

}

</script>

<!-- ==========================================
     Common JavaScript
========================================== -->

<script src="js/script.js"></script>

</body>

</html>

<?php

/* ==========================================
   Close Database Connection
========================================== */

if(isset($stmt)){

    $stmt->close();

}

if(isset($conn)){

    $conn->close();

}

?>