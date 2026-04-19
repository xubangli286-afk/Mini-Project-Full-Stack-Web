<?php
session_start();
require "conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['upload_image'])) {

    $booking_id = $_POST['booking_id'];
    $user_id = $_SESSION['user_id'];

    $checkOwner = mysqli_prepare($conn, "
        SELECT status FROM ticket 
        WHERE booking_id = ? AND user_id = ?
        LIMIT 1
    ");

    mysqli_stmt_bind_param($checkOwner, "ii", $booking_id, $user_id);
    mysqli_stmt_execute($checkOwner);
    $result = mysqli_stmt_get_result($checkOwner);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($checkOwner);

    if (!$row) {
        $_SESSION['error'] = "Invalid booking.";
        header("Location: history.php");
        exit();
    }

    if ($row['status'] === 'Confirmed') {
        $_SESSION['error'] = "This booking is already confirmed.";
        header("Location: history.php");
        exit();
    }

    if (!isset($_FILES['receipt']) || $_FILES['receipt']['error'] !== 0) {
        $_SESSION['error'] = "File upload error.";
        header("Location: history.php");
        exit();
    }

    $fileName = $_FILES['receipt']['name'];
    $fileTmp = $_FILES['receipt']['tmp_name'];
    $fileSize = $_FILES['receipt']['size'];

    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','pdf'];

    if (!in_array($fileExt, $allowed)) {
        $_SESSION['error'] = "Only JPG, PNG, and PDF allowed.";
        header("Location: history.php");
        exit();
    }

    if ($fileSize > 5 * 1024 * 1024) {
        $_SESSION['error'] = "File too large (max 5MB).";
        header("Location: history.php");
        exit();
    }

    $newName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $fileName);

    $targetDir = "uploads/receipts/";
    $targetFile = $targetDir . $newName;

    if (!move_uploaded_file($fileTmp, $targetFile)) {
        $_SESSION['error'] = "Upload failed.";
        header("Location: history.php");
        exit();
    }

    $stmt = mysqli_prepare($conn, "
        UPDATE ticket 
        SET image = ?, status = 'Paid'
        WHERE booking_id = ? AND user_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "sii", $newName, $booking_id, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['success'] = "Receipt uploaded successfully!";
    header("Location: history.php");
    exit();
}
?>