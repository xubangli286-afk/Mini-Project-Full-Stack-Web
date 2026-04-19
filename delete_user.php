<?php
// Start session and connect to database
session_start();
require "conn.php";

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: booking.php");
    exit();
}

// Check if user_id is provided
if (!isset($_GET['user_id'])) {
    header("Location: view_users.php");
    exit();
}

// Get user ID from URL
$user_id = $_GET['user_id'];

// Prevent deleting yourself
if ($user_id == $_SESSION['user_id']) {
    header("Location: view_users.php");
    exit();
}

// Prepare delete query
$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);

// Execute delete
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Redirect back after delete
header("Location: view_users.php");
exit();