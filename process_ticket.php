<?php
session_start();
require "conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    header("Location: index.php");
    exit();
}

$booking_id = $_GET['booking_id'] ?? 0;

if ($booking_id == 0) {
    header("Location: customers_tickets.php");
    exit();
}

if (isset($_POST['confirm'])) {

    $stmt = mysqli_prepare($conn, "
        UPDATE ticket 
        SET status = 'Confirmed'
        WHERE booking_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: customers_tickets.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Process Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<style>
    body {
        background-color: #90caf9;
    }
</style>

<body class="d-flex flex-column min-vh-100">
<!-- Page banner with image -->
<div class="banner" style="height:220px; background:url('images/museum_banner.jpg') center/cover; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:28px; text-shadow:2px 2px 5px black;">
    Museum Ticket Booking System
</div>
<main class="container mt-5">
<div class="card p-3 mb-3">
<h3>Process Booking #<?= $booking_id ?></h3>

<p>Are you sure you want to mark this booking as <b>Confirmed</b>?</p>

<form method="POST">
    <button name="confirm" class="btn btn-success">Yes</button>
    <a href="customers_tickets.php" class="btn btn-secondary">Cancel</a>
</form>
</div>
</main>
<?php include "footer.php"; ?>
</body>
</html>