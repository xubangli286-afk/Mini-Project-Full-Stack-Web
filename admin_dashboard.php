<?php
session_start();
require "conn.php";

// User role authentication
if ($_SESSION['role'] !== 'Staff') {
    $_SESSION['alert'] = "Access denied! Staff access only.";
    $_SESSION['alert_type'] = "danger";
    header("Location: admin_login.php");
    exit();
}
// Check if the current user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Retrieve user information stored in session variables
$fullname = $_SESSION['fullname'] ?? '';
$phoneNo = $_SESSION['phoneNo'] ?? '';
$role = $_SESSION['role'] ?? '';
$regDate = $_SESSION['regDate'] ?? '';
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
<h3 class="text-center mb-4">Book Museum Ticket Admin/Staff Management System</h3>

<!-- Display logged-in user's information -->
<p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
<p><strong>Phone Number:</strong> <?php echo htmlspecialchars($phoneNo); ?></p>
<p><strong>Role:</strong> <?php echo htmlspecialchars($role); ?></p>
<p><strong>Registration Date:</strong> <?php echo htmlspecialchars($regDate); ?></p>

</div>
</div>
</main>

<!-- Calling footer.php -->
<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>