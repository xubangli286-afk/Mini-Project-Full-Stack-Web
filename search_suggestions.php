<?php
session_start();
require "conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    exit();
}

$term = trim($_GET['term'] ?? '');
$term = "%" . $term . "%";

$stmt = mysqli_prepare($conn, "
    SELECT DISTINCT
        t.booking_id,
        u.fullname
    FROM ticket t
    JOIN users u ON t.user_id = u.user_id
    WHERE u.fullname LIKE ?
       OR t.booking_id LIKE ?
    ORDER BY u.fullname ASC
    LIMIT 10
");

mysqli_stmt_bind_param($stmt, "ss", $term, $term);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$suggestions = [];

while ($row = mysqli_fetch_assoc($result)) {
    $suggestions[] = [
        "booking_id" => $row['booking_id'],
        "fullname" => $row['fullname']
    ];
}

echo json_encode($suggestions);
?>