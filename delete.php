<?php
session_start();
require "conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['booking_id'])) {

    $booking_id = $_GET['booking_id'];

    // Delete all tickets under this booking
    $stmt = mysqli_prepare($conn, "DELETE FROM ticket WHERE booking_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}

header("Location: history.php");
exit();
?>