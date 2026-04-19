<?php
session_start();
require "conn.php";

// Check whether if form is submitted or not
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and trim all form inputs
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $phoneNo = trim($_POST['phoneNo']);

    // Validate that not any of the fields are empty
    if (empty($fullname) || empty($username) || empty($password) || empty($phoneNo)) {
        $_SESSION['alert'] = "All fields are required!"; // Set warning message
        $_SESSION['alert_type'] = "warning";
        header("Location: register.php"); // Redirect back to registration page
        exit();
    }
	
	// Validate phone number: must be digits only and 8-15 characters long
	if (!preg_match('/^[0-9]{8,15}$/', $phoneNo)) {
		$_SESSION['alert'] = "Phone number must be 8–15 digits and contain only numbers.";
		$_SESSION['alert_type'] = "warning";
		header("Location: register.php"); 
		exit();
	}
	
	// Check if the chosen username already exists in the database
	$stmt_check = mysqli_prepare($conn, "SELECT username FROM users WHERE username = ?");
	mysqli_stmt_bind_param($stmt_check, "s", $username);
	mysqli_stmt_execute($stmt_check);
	mysqli_stmt_store_result($stmt_check);

	// If username already exists, set alert and redirect
	if (mysqli_stmt_num_rows($stmt_check) > 0) {
		$_SESSION['alert'] = "Username already exists! Please choose another."; // Warning message
		$_SESSION['alert_type'] = "warning";
		header("Location: register.php");
		exit();
	}

	// Close the username check statement
	mysqli_stmt_close($stmt_check);

    // Hash the password for secure storage
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Set default user role and registration date to today's date
    $role = "Customer";         
    $regDate = date('Y-m-d');    

    // Prepare SQL statement to insert new user into database
    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (fullname, username, password, phoneNo, role, regDate) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $fullname, $username, $hashed_password, $phoneNo, $role, $regDate);

    // Execute insert statement
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['alert'] = "Registration successful! Please log in."; // Success message
        $_SESSION['alert_type'] = "success";
        mysqli_stmt_close($stmt); // Close insert statement
        header("Location: index.php"); // Redirect to login page
        exit();
    } else {
        // If the insert fails, show an error message
        $_SESSION['alert'] = "Error: " . mysqli_error($conn);
        $_SESSION['alert_type'] = "danger";
    }

    // Close database connection
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #90caf9; 
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Page banner with image -->
<div class="banner" style="height:220px; background:url('images/museum_banner.jpg') center/cover; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:28px; text-shadow:2px 2px 5px black;">
    Museum Ticket Booking System
</div>

<main class="flex-fill d-flex justify-content-center align-items-center">
    <div class="col-md-5 col-lg-4">
        <div class="card p-4">
            <!-- Display alert messages stored in session -->
            <?php
            if (isset($_SESSION['alert'])) {
                $type = $_SESSION['alert_type'] ?? 'info';
                echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>";
                echo htmlspecialchars($_SESSION['alert']);
                echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                echo "</div>";
                unset($_SESSION['alert'], $_SESSION['alert_type']); // Remove message after displaying
            }
            ?>
            <!-- Registration form header -->
            <h3 class="text-center mb-4">Register</h3>

            <!-- Registration form -->
            <form method="POST">
				<div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Write your fullname here" required>
                </div>
                <div class="mb-3">
                    <label>User Name</label>
                    <input type="text" name="username" class="form-control" placeholder="Create your username" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create a password for your account" required>
                </div>
				<div class="mb-3">
                    <label>Phone No</label>
                    <input type="text" name="phoneNo" class="form-control" placeholder="Enter your phone number, e.g: 0152910250 " required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-sm w-auto px-4">Register</button>
                </div>
				<hr>
				<div class="text-center mt-2">
					<a href="index.php" class="btn btn-outline-dark btn-sm px-3">Back</a>
				</div>
            </form>
        </div>
    </div>
</main>

<!-- Include footer -->
<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>