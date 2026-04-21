<?php
session_start();
require "conn.php";

// Security
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    echo json_encode([
        "table" => "<p class='text-danger'>Access denied</p>",
        "pagination" => ""
    ]);
    exit();
}

$limit = 5;
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;

$search = trim($_GET['search'] ?? '');
$searchQuery = "%" . $search . "%";

/* =========================
   COUNT QUERY
========================= */
$stmtTotal = mysqli_prepare($conn, "
    SELECT COUNT(DISTINCT t.booking_id) as total
    FROM ticket t
    JOIN users u ON t.user_id = u.user_id
    WHERE t.booking_id LIKE ?
       OR u.fullname LIKE ?
");

mysqli_stmt_bind_param($stmtTotal, "ss", $searchQuery, $searchQuery);
mysqli_stmt_execute($stmtTotal);
$resultTotal = mysqli_stmt_get_result($stmtTotal);
$totalRows = mysqli_fetch_assoc($resultTotal)['total'];
mysqli_stmt_close($stmtTotal);

$totalPages = ceil($totalRows / $limit);

/* =========================
   FETCH BOOKINGS
========================= */
$stmt = mysqli_prepare($conn, "
    SELECT 
        t.booking_id,
        u.fullname,
        t.booking_date,
        SUM(t.total_price) as total_amount,
        MIN(t.status) as status
    FROM ticket t
    JOIN users u ON t.user_id = u.user_id
    WHERE t.booking_id LIKE ?
       OR u.fullname LIKE ?
    GROUP BY t.booking_id
    ORDER BY t.booking_date DESC
    LIMIT ?, ?
");

mysqli_stmt_bind_param($stmt, "ssii", $searchQuery, $searchQuery, $offset, $limit);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

/* =========================
   BUILD TABLE
========================= */
$table = "<table class='table table-bordered table-striped'>";
$table .= "<thead class='table-primary'>
<tr>
<th>Booking ID</th>
<th>Customer Name</th>
<th>Date</th>
<th>Total (RM)</th>
<th>Status</th>
<th>Action</th>
</tr></thead><tbody>";

if (empty($bookings)) {

    $table .= "<tr><td colspan='6' class='text-center'>No bookings found</td></tr>";

} else {

    foreach ($bookings as $b) {

        $booking_id = htmlspecialchars($b['booking_id']);
        $fullname   = htmlspecialchars($b['fullname']);
        $date       = htmlspecialchars($b['booking_date']);
        $total      = htmlspecialchars($b['total_amount']);
        $status     = $b['status'];

        // =========================
        // STATUS BADGE
        // =========================
        if ($status === 'Confirmed') {
            $statusBadge = "<span class='badge bg-success'>Confirmed</span>";
        } elseif ($status === 'Paid') {
            $statusBadge = "<span class='badge bg-success'>Paid</span>";
        } else {
            $statusBadge = "<span class='badge bg-warning text-dark'>Pending</span>";
        }

        // =========================
        // ACTION BUTTON
        // =========================
        $actionBtn = "<a href='view_booking.php?booking_id={$booking_id}' class='btn btn-sm btn-primary'>View</a> ";

        if ($status === 'Confirmed') {

            // DISABLED BUTTON
            $actionBtn .= "<button class='btn btn-sm btn-secondary' disabled>Processed</button>";

        } else {

            // ACTIVE PROCESS BUTTON
            $actionBtn .= "
    <a href='process_ticket.php?booking_id={$booking_id}' 
       class='btn btn-sm btn-success'>
       Process
    </a>";
        }

        $table .= "<tr>
            <td>{$booking_id}</td>
            <td>{$fullname}</td>
            <td>{$date}</td>
            <td>RM {$total}</td>
            <td>{$statusBadge}</td>
            <td>{$actionBtn}</td>
        </tr>";
    }
}

$table .= "</tbody></table>";

/* =========================
   PAGINATION
========================= */
$pagination = "";

for ($i = 1; $i <= $totalPages; $i++) {
    $active = ($i == $page) ? "btn-dark" : "btn-primary";
    $pagination .= "<button class='btn btn-sm $active m-1' onclick='goToPage($i)'>$i</button>";
}

/* =========================
   RETURN JSON
========================= */
echo json_encode([
    "table" => $table,
    "pagination" => $pagination
]);
?>