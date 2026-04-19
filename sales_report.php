<?php
session_start();
require "conn.php";

// Only staff can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<style>
    body {
        background-color: #90caf9;
    }
</style>
<body class="d-flex flex-column min-vh-100">

<?php include "header.php"; ?>

<main class="flex-fill container my-4">
    <h3 class="mb-4">Sales Report</h3>

    <!-- DAILY SALES -->
    <div class="card mb-4 p-3">
        <h5>Daily Sales Report</h5>
        <table class="table table-bordered">
            <tr class="table-primary">
                <th>Date</th>
                <th>Total Bookings</th>
                <th>Total Revenue (RM)</th>
            </tr>

            <?php
            $daily = mysqli_query($conn, "
                SELECT booking_date, 
                COUNT(DISTINCT booking_id) as total_bookings,
                SUM(total_price) as revenue
                FROM ticket
                GROUP BY booking_date
                ORDER BY booking_date DESC
            ");

            while ($row = mysqli_fetch_assoc($daily)) {
                echo "<tr>
                    <td>{$row['booking_date']}</td>
                    <td>{$row['total_bookings']}</td>
                    <td>RM {$row['revenue']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>


    <!-- MONTHLY SALES -->
    <div class="card mb-4 p-3">
        <h5>Monthly Sales Report</h5>
        <table class="table table-bordered">
            <tr class="table-primary">
                <th>Month</th>
                <th>Total Bookings</th>
                <th>Total Revenue (RM)</th>
            </tr>

            <?php
            $monthly = mysqli_query($conn, "
                SELECT DATE_FORMAT(booking_date, '%Y-%m') as month,
                COUNT(DISTINCT booking_id) as total_bookings,
                SUM(total_price) as revenue
                FROM ticket
                GROUP BY month
                ORDER BY month DESC
            ");

            while ($row = mysqli_fetch_assoc($monthly)) {
                echo "<tr>
                    <td>{$row['month']}</td>
                    <td>{$row['total_bookings']}</td>
                    <td>RM {$row['revenue']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>


    <!-- CATEGORY ANALYSIS -->
    <div class="card mb-4 p-3">
        <h5>Ticket Category Analysis</h5>
        <table class="table table-bordered">
            <tr class="table-primary">
                <th>Category</th>
                <th>Total Quantity Sold</th>
            </tr>

            <?php
            $category = mysqli_query($conn, "
                SELECT category, SUM(quantity) as total_qty
                FROM ticket
                GROUP BY category
                ORDER BY total_qty DESC
            ");

            while ($row = mysqli_fetch_assoc($category)) {
                echo "<tr>
                    <td>{$row['category']}</td>
                    <td>{$row['total_qty']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>

</main>

<?php include "footer.php"; ?>

</body>
</html>