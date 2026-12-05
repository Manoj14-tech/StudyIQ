<?php
session_start();

// Check whether the user is logged in
if (empty($_SESSION['user_id'])) {

    // User is not logged in
    header("Location: ../index.php");
    exit();
	
}
?>