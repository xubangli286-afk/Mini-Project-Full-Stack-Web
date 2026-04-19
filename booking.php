<?php
session_start();
require "conn.php";

// Function to calculate total price of selected tickets
function calculateTotalPrice($tickets) {
    $total = 0;
    foreach ($tickets as $ticket) {
        $total += $ticket['total']; // Use total field directly
    }
    return $total;
}

// Check if the current user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Retrieve user information stored in session variables
$fullname = $_SESSION['fullname'] ?? '';
$phoneNo = $_SESSION['phoneNo'] ?? '';
$role = $_SESSION['role'] ?? '';
$regDate = $_SESSION['regDate'] ?? '';

// Set the default timezone for the date function
date_default_timezone_set('Asia/Kuala_Lumpur');

// Define ticket types and their prices using an array
$ticketPrices = ["Adult"=>5, "Student"=>1, "Child"=>2];

// Check if the form is submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve selected booking date and ticket quantities from the form
    $bookingDate = $_POST['bookingDate'];
    $quantities = $_POST['quantity'] ?? [];

    // Date validation for checking if date is earlier today
    if ($bookingDate < date('Y-m-d')) {
        $_SESSION['alert'] = "Booking date cannot be in the past!";
        $_SESSION['alert_type'] = "warning";
        header("Location: booking.php");
        exit();
    }

    // Initialize variables to track the selected tickets and store booking data
    $anyTicket = false;
    $bookingData = [];

    // Loop every ticket type to process selected quantities
    foreach($ticketPrices as $type => $price) {

        // Convert the quantity input to integer data type
        $qty = intval($quantities[$type] ?? 0);

        // Check if at least one ticket of this type is selected 
        if ($qty > 0) {
            $anyTicket = true;

            // Store booking information in an array format
            $bookingData[] = [
                'type' => $type,
                'quantity' => $qty,
                'total' => $price * $qty
            ];
        }
    }

    // If at least one ticket is selected, store booking data in session and go to confirmation page
    if ($anyTicket) {
        $totalPrice = calculateTotalPrice($bookingData);

        $_SESSION['pending_booking'] = [
            'booking_date' => $bookingDate,
            'tickets' => $bookingData,
            'total_price' => $totalPrice
        ];
        header("Location: confirm_booking.php");
        exit();
    } 
    // If no tickets were selected, show warning message and return to booking page
    else {
        $_SESSION['alert'] = "Please select at least one ticket!";
        $_SESSION['alert_type'] = "warning";
        header("Location: booking.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Museum Ticket Booking</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
        body {
            background-color: #90caf9; 
        }
</style>
</head>

<!-- Use flexbox layout so footer stays at bottom -->
<body class="d-flex flex-column min-vh-100">

<!-- Calling header.php -->
<?php include "header.php"; ?>

<!-- Main content section is centered vertically and horizontally -->
<main class="flex-fill d-flex justify-content-center align-items-center">
<div class="col-md-6 col-lg-5">
<div class="card p-4">

<?php
// Display alert message if one exists in session
if(isset($_SESSION['alert'])){
$type=$_SESSION['alert_type']??'info';
echo "<div class='alert alert-{$type} alert-dismissible fade show'>";
echo htmlspecialchars($_SESSION['alert']);
echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";

// Remove alert message after displaying it
unset($_SESSION['alert'],$_SESSION['alert_type']);
}
?>

<!-- Booking page title -->
<h3 class="text-center mb-4">Book Museum Ticket</h3>

<!-- Display logged-in user's information -->
<p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
<p><strong>Phone Number:</strong> <?php echo htmlspecialchars($phoneNo); ?></p>
<p><strong>Role:</strong> <?php echo htmlspecialchars($role); ?></p>
<p><strong>Registration Date:</strong> <?php echo htmlspecialchars($regDate); ?></p>

<hr>

<!-- Booking form -->
<form method="POST">
<div class="mb-3">
<label>Booking Date</label>
<input type="date" name="bookingDate" class="form-control" required>
</div>

<!-- Section for selecting ticket quantities -->
<div class="mb-3">
<label>Ticket Quantities</label>

<!-- Generate ticket input fields dynamically for each ticket type -->
<?php foreach($ticketPrices as $type => $price): ?>
<div class="d-flex justify-content-between align-items-center mb-2">

    <!-- Display ticket type and price -->
    <span><?php echo $type; ?> (RM<?php echo $price; ?>)</span>

    <!-- Input field for ticket quantity -->
    <input type="number" name="quantity[<?php echo $type; ?>]" class="form-control" min="0" value="0" style="width:80px;">
</div>
<?php endforeach; ?>
</div>

<!-- The submit button to proceed with booking -->
<div class="text-center">
<button type="submit" class="btn btn-primary btn-sm px-4">Proceed Booking</button>
</div>
</form>
</div>
</div>
</main>

<!-- Calling footer.php -->
<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>