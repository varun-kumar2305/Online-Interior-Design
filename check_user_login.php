<?php
session_start(); // Start session to track user login status

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to login.php with a redirect parameter
    header("Location: login.php?redirect=design.php");
    exit();
} else {
    // User is logged in, redirect to design.php
    header("Location: design.php");
    exit();
}
?>