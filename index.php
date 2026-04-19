<?php
session_start();
require "conn.php";

// Check if form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and trim the username and password entered by the user
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Ensure that both username and password are entered
    if (empty($username) || empty($password)) {
        $_SESSION['alert'] = "Both username and password are required!";
        $_SESSION['alert_type'] = "warning";
        header("Location: index.php"); 
        exit();
    }

    // Prepare SQL query to fetch user data based on the entered username
    $stmt = mysqli_prepare($conn, "SELECT user_id, fullname, username, password, role, phoneNo, regDate FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Check if a user exists with the provided username
    if ($row = mysqli_fetch_assoc($result)) {

        // Verify the entered password against the hashed password stored in database
        if (password_verify($password, $row['password'])) {
			
			// User role authentication
			  if ($row['role'] !== 'Customer') {
                $_SESSION['alert'] = "Access denied! For customers only.";
                $_SESSION['alert_type'] = "danger";
                header("Location: index.php");
                exit();
            }

            // Store user details in session variables for use across pages
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['phoneNo'] = $row['phoneNo'];
            $_SESSION['role'] = $row['role'];       
            $_SESSION['regDate'] = $row['regDate'];

            // Set a cookie to remember username for 1 hour across site
            setcookie("username", $row['username'], time() + 3600, "/");

            // Redirect to the booking page upon successful login
            header("Location: booking.php");
            exit();
        } else {
            // Password validation if the password is correct or wrong
            $_SESSION['alert'] = "Invalid password!";
            $_SESSION['alert_type'] = "danger";
        }

    } else {
        // Show a message if the username is not found in the database
        $_SESSION['alert'] = "User not found!";
        $_SESSION['alert_type'] = "danger";
    }

    // Close the prepared statement and database connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Redirect back to login page after processing
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #90caf9; /* Light blue background for page */
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Page banner with image -->
<div class="banner" style="height:220px; background:url('images/museum_banner.jpg') center/cover; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:28px; text-shadow:2px 2px 5px black;">
    Museum Ticket Booking System
</div>

<!-- Main content area is centered vertically and horizontally -->
<main class="flex-fill d-flex justify-content-center align-items-center">
    <div class="col-md-5 col-lg-4">
        <div class="card p-4">

            <!-- Display alert messages if any exist in session -->
            <?php
            if (isset($_SESSION['alert'])) {
                $type = $_SESSION['alert_type'] ?? 'info';
                echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>";
                echo htmlspecialchars($_SESSION['alert']); 
                echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                echo "</div>";
                unset($_SESSION['alert'], $_SESSION['alert_type']);
            }
            ?>

            <!-- Header for login form -->
            <h3 class="text-center mb-4">Login</h3>
            <!-- Login form -->
            <form method="POST" action="">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-sm w-auto px-4">Login</button>
                </div>
                <hr>
                <!-- Section for redirecting users to registration page with a button-->
                <div class="text-center">
                    <p class="mb-2">Still don't have an account?</p>
                    <a href="register.php" class="btn btn-outline-secondary btn-sm px-3">Register Now</a>
                </div>
				<div class="text-center mt-2">
					<a href="admin_login.php" class="btn btn-outline-dark btn-sm px-3">Admin Login</a>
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