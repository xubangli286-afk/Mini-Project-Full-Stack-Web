<?php
// Start session and connect to database
session_start();
require "conn.php";

// Check if user is logged in and has staff role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    header("Location: booking.php"); // Redirect non-staff users
    exit();
}

// Check if user_id is provided via GET, else redirect
if (!isset($_GET['user_id'])) {
    header("Location: view_users.php");
    exit();
}

// Get the user_id from URL
$user_id = $_GET['user_id'];

// Fetch user data from database
$stmt = mysqli_prepare($conn, "SELECT fullname, username, phoneNo, role FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form input values
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $phoneNo = $_POST['phoneNo'];
    $role = $_POST['role'];

    // Update user details in database
    $stmt = mysqli_prepare($conn, "UPDATE users SET fullname=?, username=?, phoneNo=?, role=? WHERE user_id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $fullname, $username, $phoneNo, $role, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Set success alert
    $_SESSION['alert'] = "User updated successfully!";
    $_SESSION['alert_type'] = "success";

    // Redirect back to view users page
    header("Location: view_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        /* Page background color */
        body {
            background-color: #90caf9; 
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- Include header -->
    <?php include "header.php"; ?>
    <main class="flex-fill d-flex justify-content-center align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4">

                <h3 class="text-center mb-4">Edit User</h3>

                <!-- Edit User Form -->
                <form method="POST">
                    <!-- Full Name Field -->
                    <div class="mb-2">
                        <label>Full Name</label>
                        <input type="text" name="fullname" class="form-control"
                        value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                    </div>

                    <!-- Username Field -->
                    <div class="mb-2">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control"
                        value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>

                    <!-- Phone Number Field -->
                    <div class="mb-2">
                        <label>Phone Number</label>
                        <input type="text" name="phoneNo" class="form-control"
                        value="<?php echo htmlspecialchars($user['phoneNo']); ?>" required>
                    </div>

                    <!-- Role Selection Field -->
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="user" <?php if($user['role']=='customer') echo 'selected'; ?>>Customer</option>
                            <option value="staff" <?php if($user['role']=='staff') echo 'selected'; ?>>Staff</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-warning btn-sm px-4">Update</button>
                    </div>

                </form>

            </div>
        </div>
    </main>

    <!-- Include footer file -->
    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>