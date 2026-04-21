<?php
session_start();
require "conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'] ?? '';
$phoneNo = $_SESSION['phoneNo'] ?? '';
$role = $_SESSION['role'] ?? '';
$regDate = $_SESSION['regDate'] ?? '';

$ticketPrices = ["Adult"=>5, "Student"=>1, "Child"=>2];

$booking_id = $_GET['booking_id'] ?? 0;

date_default_timezone_set('Asia/Kuala_Lumpur');

/* GET EXISTING BOOKING DATE */
$stmt = mysqli_prepare($conn,"SELECT booking_date FROM ticket WHERE booking_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt,"i",$booking_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt,$booking_date);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

/* GET EXISTING TICKETS */
$stmt = mysqli_prepare($conn,"SELECT category, quantity FROM ticket WHERE booking_id=?");
mysqli_stmt_bind_param($stmt,"i",$booking_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$existingQty = [];
while($row = mysqli_fetch_assoc($result)){
    $existingQty[$row['category']] = $row['quantity'];
}

mysqli_stmt_close($stmt);


/* UPDATE BOOKING */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $bookingDate = $_POST['bookingDate'];
    $quantities = $_POST['quantity'];

    // Prevent past date
    if ($bookingDate < date('Y-m-d')) {
        $_SESSION['alert'] = "Booking date cannot be in the past!";
        $_SESSION['alert_type'] = "warning";
        header("Location: edit.php?booking_id=" . $booking_id);
        exit();
    }

    $anyTicket = false;

    foreach($ticketPrices as $type => $price){

        $qty = intval($quantities[$type] ?? 0);

        if ($qty > 0) {
            $anyTicket = true;
        }
    }

    // Must select at least one ticket
    if (!$anyTicket) {
        $_SESSION['alert'] = "Please select at least one ticket!";
        $_SESSION['alert_type'] = "warning";
        header("Location: edit.php?booking_id=" . $booking_id);
        exit();
    }

    // Proceed update
    foreach($ticketPrices as $type => $price){

        $qty = intval($quantities[$type] ?? 0);
        $total = $qty * $price;

        $stmt = mysqli_prepare($conn,
        "UPDATE ticket SET quantity=?, total_price=?, booking_date=? 
         WHERE booking_id=? AND category=?");

        mysqli_stmt_bind_param($stmt,"iisis",$qty,$total,$bookingDate,$booking_id,$type);
        mysqli_stmt_execute($stmt);
    }

    $_SESSION['success'] = "Booking updated successfully!";
    header("Location: history.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Booking</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
body{
background-color:#90caf9;
}
</style>

</head>

<body class="d-flex flex-column min-vh-100">

<?php include "header.php"; ?>

<main class="flex-fill d-flex justify-content-center align-items-center">

<div class="col-md-6 col-lg-5">
<div class="card p-4">

<?php if(isset($_SESSION['alert'])): ?>
    <div class="alert alert-<?php echo $_SESSION['alert_type'] ?? 'info'; ?> alert-dismissible fade show">
        <?php 
            echo htmlspecialchars($_SESSION['alert']); 
            unset($_SESSION['alert'], $_SESSION['alert_type']);
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h3 class="text-center mb-4">Edit Museum Ticket</h3>

<p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
<p><strong>Phone Number:</strong> <?php echo htmlspecialchars($phoneNo); ?></p>
<p><strong>Role:</strong> <?php echo htmlspecialchars($role); ?></p>
<p><strong>Registration Date:</strong> <?php echo htmlspecialchars($regDate); ?></p>

<hr>

<form method="POST">

<div class="mb-3">
<label>Booking Date</label>
<input type="date" name="bookingDate" class="form-control"
value="<?php echo $booking_date; ?>" required>
</div>

<div class="mb-3">
<label>Ticket Quantities</label>

<?php foreach($ticketPrices as $type => $price): ?>

<div class="d-flex justify-content-between align-items-center mb-2">

<span><?php echo $type; ?> (RM<?php echo $price; ?>)</span>

<input
type="number"
name="quantity[<?php echo $type; ?>]"
class="form-control"
min="0"
style="width:80px;"
value="<?php echo $existingQty[$type] ?? 0; ?>"
>

</div>

<?php endforeach; ?>

</div>

<div class="text-center">
<button type="submit" class="btn btn-primary btn-sm px-4">
Save
</button>

<a href="history.php" class="btn btn-secondary btn-sm px-3">
Cancel
</a>
</div>

</form>

</div>
</div>

</main>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>