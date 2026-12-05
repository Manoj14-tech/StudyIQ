<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">

    <h2 class="logo">
        StudyIQ
    </h2>

    <button
        id="toggleSidebar"
        class="menu-toggle"
        type="button">

        <i class="fas fa-bars"></i>

    </button>

</div>

    <ul class="menu">

        <li>

            <a
                href="dashboard.php"
                class="<?= ($currentPage=="dashboard.php") ? "active" : "" ?>">

                <i class="fas fa-home"></i>

                <span>Dashboard</span>

            </a>

        </li>

        <li>

            <a
                href="quiz.php"
                class="<?= ($currentPage=="quiz.php") ? "active" : "" ?>">

                <i class="fas fa-file-upload"></i>

                <span>Generate Quiz</span>

            </a>

        </li>

        <li>

            <a
                href="report.php"
                class="<?= ($currentPage=="report.php") ? "active" : "" ?>">

                <i class="fas fa-chart-bar"></i>

                <span>Reports</span>

            </a>

        </li>

        <li>

            <a
                href="profile.php"
                class="<?= ($currentPage=="profile.php") ? "active" : "" ?>">

                <i class="fas fa-user-circle"></i>

                <span>Profile</span>

            </a>

        </li>

        <li>

            <a href="php/logout.php">

                <i class="fas fa-sign-out-alt"></i>

                <span>Logout</span>

            </a>

        </li>

    </ul>

</div>