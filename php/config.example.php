<?php

// StudyIQ Database Configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "studyiq";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Unable to connect to the database.");
}

if (!$conn->set_charset("utf8mb4")) {
    die("Error loading character set: " . $conn->error);
}

?>
