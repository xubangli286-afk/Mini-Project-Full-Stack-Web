<?php
session_start();
require "conn.php";

// Redirect to login page if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Retrieve user info from session
$userId = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'] ?? '';
$phoneNo = $_SESSION['phoneNo'] ?? '';
$role = $_SESSION['role'] ?? '';
$regDate = $_SESSION['regDate'] ?? '';

// Prepare and execute query to fetch all distinct bookings for this user, ordered by booking date descending
$stmt = mysqli_prepare($conn, "SELECT DISTINCT booking_id, booking_date FROM ticket WHERE user_id = ? ORDER BY booking_date DESC");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $booking_id, $booking_date);

// Store all fetched bookings in an array
$bookings = [];
while (mysqli_stmt_fetch($stmt)) {
    $bookings[] = [
        'booking_id' => $booking_id,
        'booking_date' => $booking_date
    ];
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking History</title>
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
<h3 class="mb-4">Booking History</h3>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?php 
            echo $_SESSION['error']; 
            unset($_SESSION['error']);
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?php 
            echo $_SESSION['success']; 
            unset($_SESSION['success']);
        ?>
    </div>
<?php endif; ?>

<?php if (empty($bookings)): ?>
    <p>No bookings yet.</p>
<?php else: ?>

<?php foreach($bookings as $booking): ?>

    <div class="card mb-3">

        <div class="card-header bg-primary text-white">
            <strong>Booking ID: <?php echo $booking['booking_id']; ?></strong>
            <span class="float-end"><?php echo htmlspecialchars($booking['booking_date']); ?></span>
        </div>

        <div class="card-body">

            <?php
            // UPDATED QUERY (added status + image)
            $stmt2 = mysqli_prepare($conn, "
                SELECT category, quantity, total_price, status, image 
                FROM ticket 
                WHERE booking_id = ?
            ");

            mysqli_stmt_bind_param($stmt2, "i", $booking['booking_id']);
            mysqli_stmt_execute($stmt2);
            $result2 = mysqli_stmt_get_result($stmt2);
            $tickets = mysqli_fetch_all($result2, MYSQLI_ASSOC);
            mysqli_stmt_close($stmt2);

            $grandTotal = 0;

            $status = $tickets[0]['status'] ?? 'Pending';
            $image = $tickets[0]['image'] ?? null;
            ?>

            <!-- STATUS -->
           <div class="mb-2">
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
</div>

           <!-- RECEIPT -->
<?php if (!empty($image)): ?>

    <div class="mb-2">
        <strong>Receipt:</strong><br>

        <?php 
        $fileExt = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        ?>

        <?php if (in_array($fileExt, ['jpg','jpeg','png'])): ?>

            <!-- IMAGE PREVIEW -->
            <img src="uploads/receipts/<?php echo htmlspecialchars($image); ?>"
                 style="max-width:150px; border:1px solid #ccc; border-radius:6px; cursor:pointer;"
                 onclick="openImage(this.src)">

        <?php elseif ($fileExt === 'pdf'): ?>

            <!-- PDF LINK -->
            <a href="uploads/receipts/<?php echo htmlspecialchars($image); ?>"
               target="_blank"
               class="btn btn-sm btn-danger">
                📄 View PDF Receipt
            </a>

        <?php else: ?>

            <span class="text-muted">Unsupported file type</span>

        <?php endif; ?>

    </div>

<?php else: ?>
    <div class="text-muted mb-2">No receipt uploaded</div>
<?php endif; ?>

<!-- UPLOAD / CHANGE BUTTON -->
<form method="POST"
      action="upload_receipt.php"
      enctype="multipart/form-data"
      id="uploadForm<?php echo $booking['booking_id']; ?>">

    <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
    <input type="hidden" name="upload_image" value="1">

    <input type="file"
           name="receipt"
           id="fileInput<?php echo $booking['booking_id']; ?>"
           style="display:none;"
           onchange="confirmUpload(<?php echo $booking['booking_id']; ?>)">

    <?php if ($status !== 'Confirmed'): ?>

    <button type="button"
            class="btn btn-primary btn-sm"
            onclick="document.getElementById('fileInput<?php echo $booking['booking_id']; ?>').click();">
        <?php echo !empty($image) ? "Change Receipt" : "Upload Receipt"; ?>
    </button>

<?php else: ?>

    <button class="btn btn-secondary btn-sm" disabled>
        Locked (Confirmed)
    </button>

<?php endif; ?>

</form>

      

            <!-- ORIGINAL LIST -->
            <ul class="list-group mb-2">

            <?php foreach($tickets as $t):
                $qty = intval($t['quantity']);
                $totalPrice = $t['total_price'];
                $grandTotal += $totalPrice;
            ?>

                <li class="list-group-item d-flex justify-content-between">
                    <?php echo htmlspecialchars($t['category']); ?> x <?php echo $t['quantity']; ?>
                    <span>Total: RM<?php echo $totalPrice; ?></span>
                </li>

            <?php endforeach; ?>

                <li class="list-group-item d-flex justify-content-between fw-bold">
                    Grand Total Price of Tickets
                    <span>RM<?php echo $grandTotal; ?></span>
                </li>

            </ul>

            <!-- ACTION BUTTONS -->
            <div>
                <a href="edit.php?booking_id=<?php echo $booking['booking_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete.php?booking_id=<?php echo $booking['booking_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                <a href="print.php?booking_id=<?php echo $booking['booking_id']; ?>" class="btn btn-sm btn-success" target="_blank">Print</a>
            </div>

        </div>
    </div>

<?php endforeach; ?>

<?php endif; ?>

<!-- IMAGE MODAL -->
<div id="imageModal"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
     background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:9999;">

    <img id="modalImg"
         style="max-width:90%; max-height:90%; border-radius:10px; transition:0.25s ease;">
</div>

</main>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CONFIRM UPLOAD SCRIPT -->
<script>
function confirmUpload(id) {

    let fileInput = document.getElementById("fileInput" + id);

    if (!fileInput.files.length) return;

    let confirmAction = confirm("Do you want to upload this receipt image?");

    if (confirmAction) {
        document.getElementById("uploadForm" + id).submit();
    }
}

function openImage(src) {
    let modal = document.getElementById("imageModal");
    let img = document.getElementById("modalImg");

    img.src = src;
    modal.style.display = "flex";

    // animation
    img.style.transform = "scale(0.8)";
    setTimeout(() => {
        img.style.transform = "scale(1)";
    }, 50);
}

document.getElementById("imageModal").onclick = function () {
    this.style.display = "none";
};
</script>

</body>
</html>