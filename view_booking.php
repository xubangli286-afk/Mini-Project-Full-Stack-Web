<?php
session_start();
require "conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    header("Location: index.php");
    exit();
}

$booking_id = $_GET['booking_id'] ?? 0;

/* GET BOOKING + CUSTOMER */
$stmt = mysqli_prepare($conn, "
    SELECT 
        t.booking_id,
        t.booking_date,
        t.image,
        u.fullname,
        u.phoneNo,
        MAX(
            CASE 
                WHEN t.status = 'Confirmed' THEN 3
                WHEN t.status = 'Paid' THEN 2
                WHEN t.status = 'Rejected' THEN 0
                ELSE 1
            END
        ) AS status_level
    FROM ticket t
    JOIN users u ON t.user_id = u.user_id
    WHERE t.booking_id = ?
    GROUP BY t.booking_id
");

mysqli_stmt_bind_param($stmt, "i", $booking_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$statusLevel = $data['status_level'] ?? 1;

if ($statusLevel == 3) {
    $status = "Confirmed";
} elseif ($statusLevel == 2) {
    $status = "Paid";
} elseif ($statusLevel == 0) {
    $status = "Rejected";
} else {
    $status = "Pending";
}

/* GET ITEMS */
$stmt2 = mysqli_prepare($conn, "
    SELECT category, quantity, total_price
    FROM ticket
    WHERE booking_id = ?
");

mysqli_stmt_bind_param($stmt2, "i", $booking_id);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);
$items = mysqli_fetch_all($result2, MYSQLI_ASSOC);
mysqli_stmt_close($stmt2);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Details</title>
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

<main class="flex-fill container my-4">
<h3>Booking Details</h3>
<div class="card p-3 mb-3">

    <p><strong>Customer:</strong> <?= htmlspecialchars($data['fullname']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($data['phoneNo']) ?></p>
    <p><strong>Booking ID:</strong> <?= $data['booking_id'] ?></p>
    <p><strong>Date:</strong> <?= $data['booking_date'] ?></p>

   <!-- STATUS -->
    <p>
        <strong>Status:</strong>

        <?php if ($status == 'Confirmed'): ?>
            <span class="badge bg-success">Confirmed</span>
        <?php elseif ($status == 'Paid'): ?>
            <span class="badge bg-success">Paid</span>
        <?php elseif ($status == 'Rejected'): ?>
            <span class="badge bg-danger">Rejected</span>
        <?php else: ?>
            <span class="badge bg-warning text-dark">Pending</span>
        <?php endif; ?>
    </p>

   <!-- RECEIPT -->
<p><strong>Receipt:</strong></p>

<?php if (!empty($data['image'])): 
    $file = $data['image'];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
?>

    <?php if (in_array($ext, ['jpg','jpeg','png','gif'])): ?>
        <img src="uploads/receipts/<?= htmlspecialchars($file) ?>"
             style="max-width:250px; border:1px solid #ccc; border-radius:8px; cursor:pointer;"
             onclick="openImage(this.src)">

    <?php elseif ($ext == 'pdf'): ?>
        <a href="uploads/receipts/<?= htmlspecialchars($file) ?>" target="_blank" class="btn btn-sm btn-primary">
            View PDF Receipt
        </a>

    <?php else: ?>
        <p class="text-muted">Unsupported file type</p>
    <?php endif; ?>

<?php else: ?>
    <p class="text-muted">No receipt uploaded</p>
<?php endif; ?>

<!-- ITEMS -->
<div class="card p-3">

<h5>Tickets</h5>

<table class="table table-bordered">
    <thead>
        <tr class="table-primary">
            <th>Category</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
    <?php
    $grand = 0;
    foreach ($items as $i):
        $grand += $i['total_price'];
    ?>
        <tr>
            <td><?= htmlspecialchars($i['category']) ?></td>
            <td><?= $i['quantity'] ?></td>
            <td>RM <?= $i['total_price'] ?></td>
        </tr>
    <?php endforeach; ?>

        <tr class="fw-bold">
            <td colspan="2">Grand Total</td>
            <td>RM <?= $grand ?></td>
        </tr>
    </tbody>
</table>

</div>

<div class="text-center mt-2">
					<a href="customers_tickets.php" class="btn btn-outline-dark btn-sm px-3">Back</a>
				</div>

<!-- IMAGE MODAL -->
<div id="imageModal"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
     background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:9999;">

    <img id="modalImg"
         style="max-width:90%; max-height:90%; border-radius:10px;">
</div>
</main>
<?php include "footer.php"; ?>
<script>
function openImage(src) {
    document.getElementById("modalImg").src = src;
    document.getElementById("imageModal").style.display = "flex";
}

document.getElementById("imageModal").onclick = function () {
    this.style.display = "none";
}
</script>
</body>
</html>