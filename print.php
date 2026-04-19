<?php
require 'conn.php';
session_start();

if (!isset($_GET['booking_id'])) {
    echo "No booking selected.";
    exit();
}

$booking_id = $_GET['booking_id'];

/* =========================
   GET DATA (INCLUDING STATUS)
========================= */
$sql = "SELECT 
            u.fullname, 
            t.booking_date,
            t.status,
            t.category, 
            t.quantity, 
            t.total_price
        FROM ticket t
        JOIN users u ON t.user_id = u.user_id
        WHERE t.booking_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $booking_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$tickets = [];
$fullname = "";
$booking_date = "";
$status = "";
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $fullname = $row['fullname'];
    $booking_date = $row['booking_date'];
    $status = $row['status'];

    $tickets[] = $row;
    $total += $row['total_price'];
}

/* =========================
   NORMALIZE STATUS (IMPORTANT FIX)
========================= */
$status = strtolower(trim($status));
?>

<!DOCTYPE html>
<html>
<head>
<title>Print Ticket</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
body{
    background-color:#90caf9;
}

@media print{
    header, footer, .print-btn{
        display:none;
    }
}
</style>

</head>

<body class="d-flex flex-column min-vh-100">

<?php include "header.php"; ?>

<main class="flex-fill container my-4">

<h3 class="mb-4 text-center">Museum Ticket</h3>

<div class="card p-4">

<p><strong>Customer Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>

<p><strong>Booking Date:</strong> <?php echo htmlspecialchars($booking_date); ?></p>

<!-- STATUS ADDED BELOW BOOKING DATE -->
<p>
    <strong>Status:</strong>

    <?php if ($status == 'confirmed'): ?>
        <span class="badge bg-success">Confirmed</span>

    <?php elseif ($status == 'paid'): ?>
        <span class="badge bg-success">Paid</span>

    <?php elseif ($status == 'rejected'): ?>
        <span class="badge bg-danger">Rejected</span>

    <?php else: ?>
        <span class="badge bg-warning text-dark">Pending</span>
    <?php endif; ?>
</p>

<hr>

<h5>Ticket Details</h5>

<table class="table table-bordered">
<thead>
<tr class="table-primary">
<th>Category</th>
<th>Quantity</th>
<th>Price</th>
</tr>
</thead>

<tbody>

<?php foreach ($tickets as $t) { ?>

<tr>
<td><?php echo htmlspecialchars($t['category']); ?></td>
<td><?php echo $t['quantity']; ?></td>
<td>RM <?php echo $t['total_price']; ?></td>
</tr>

<?php } ?>

</tbody>
</table>

<h5 class="text-end">Total: RM <?php echo $total; ?></h5>

<div class="text-center mt-3">
<button onclick="window.print()" class="btn btn-primary btn-sm px-4 print-btn">
Print
</button>
</div>

</div>

</main>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>