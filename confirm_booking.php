<?php
// Start the session to access session variables
session_start();

// Include the database connection file
require "conn.php";

// Check if the user is logged in and has a pending booking
// If not, redirect them back to the booking page
if (!isset($_SESSION['user_id']) || !isset($_SESSION['pending_booking'])) {
    header("Location: booking.php");
    exit();
}

// Retrieve the pending booking data from the session
$booking = $_SESSION['pending_booking'];

// Get the booking date
$bookingDate = $booking['booking_date'];

// Get the selected ticket information
$tickets = $booking['tickets'];

// Check if the form is submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Generate a unique booking_id by finding the current maximum booking_id and adding 1
    $result = mysqli_query($conn, "SELECT IFNULL(MAX(booking_id),0)+1 AS next_id FROM ticket");

    // Fetch the result as an associative array
    $row = mysqli_fetch_assoc($result);

    // Store the new booking_id
    $booking_id = $row['next_id'];

    // Loop through each ticket in the booking
    foreach($tickets as $ticket){

        // Prepare SQL statement to insert ticket information into the database
        $stmt = mysqli_prepare($conn, "INSERT INTO ticket(booking_id, total_price, booking_date, user_id, category, quantity) VALUES(?,?,?,?,?,?)");

        // Store the total price of the ticket
        $totalPrice = $ticket['total'];

        // Bind the parameters to the prepared statement
        // i = integer, s = string
		mysqli_stmt_bind_param($stmt, "iisisi",
			$booking_id,             // booking group ID
			$ticket['total'],        // total price
			$bookingDate,            // booking date
			$_SESSION['user_id'],    // user ID from session
			$ticket['type'],         // ticket category/type
			$ticket['quantity']      // number of tickets
		);

        // Execute the SQL statement
        mysqli_stmt_execute($stmt);

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    }

    // Remove the pending booking data from the session after confirmation
    unset($_SESSION['pending_booking']);

    // Create a success alert message
    $_SESSION['alert'] = "Booking confirmed!";

    // Set the alert type for styling
    $_SESSION['alert_type'] = "success";

    // Redirect the user to booking history page
    header("Location: history.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <!-- Page title -->
    <title>Confirm Booking</title>

    <!-- Bootstrap CSS for styling -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<style>
        /* Set the background color of the page */
        body {
            background-color: #90caf9; 
        }
</style>

<body>

<!-- Include the header navigation -->
<?php include "header.php"; ?>

<div class="container mt-4">

<!-- Page heading -->
<h3>Confirm Your Booking</h3>

<!-- Display the booking date -->
<p><strong>Booking Date:</strong> <?php echo htmlspecialchars($bookingDate); ?></p>

<ul class="list-group mb-3">

<?php 

// Initialize the grand total price
$grandTotal = 0;

// Loop through each ticket to display the booking summary
foreach($tickets as $ticket){

    // Add each ticket total to the grand total
    $grandTotal += $ticket['total'];

    // Display the ticket type, quantity, and total price
    echo "<li class='list-group-item d-flex justify-content-between'>{$ticket['type']} x {$ticket['quantity']}<span>RM{$ticket['total']}</span></li>";
}
?>
<!-- Display the grand total price -->
<li class='list-group-item d-flex justify-content-between fw-bold'>Total<span>RM<?php echo $grandTotal;?></span></li>
</ul>
<!-- Form for confirming the booking -->
<form method="POST">
    <!-- Confirm booking button -->
    <button type="submit" class="btn btn-success">Confirm Booking</button>

    <!-- Cancel button -->
    <a href="booking.php" class="btn btn-secondary">Cancel</a>
</form>
</div>
<!-- Include the footer -->
<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>