<?php
session_start();
require "conn.php";

// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    echo json_encode([
        "table" => "<p class='text-danger'>Access denied</p>",
        "pagination" => ""
    ]);
    exit();
}

// Pagination settings
$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$search = $_GET['search'] ?? '';
$offset = ($page - 1) * $limit;

// Prepare search
$searchQuery = "%" . $search . "%";
$isNumeric = is_numeric($search);

// COUNT TOTAL USERS
if ($isNumeric) {
    $stmtTotal = mysqli_prepare($conn, "
        SELECT COUNT(*) as total FROM users 
        WHERE user_id = ? 
        OR fullname LIKE ? 
        OR username LIKE ?
    ");
    mysqli_stmt_bind_param($stmtTotal, "iss",
        $search, $searchQuery, $searchQuery
    );
} else {
    $stmtTotal = mysqli_prepare($conn, "
        SELECT COUNT(*) as total FROM users 
        WHERE fullname LIKE ? 
        OR username LIKE ?
    ");
    mysqli_stmt_bind_param($stmtTotal, "ss",
        $searchQuery, $searchQuery
    );
}

mysqli_stmt_execute($stmtTotal);
$resultTotal = mysqli_stmt_get_result($stmtTotal);
$rowTotal = mysqli_fetch_assoc($resultTotal);
$totalUsers = $rowTotal['total'];
mysqli_stmt_close($stmtTotal);

$totalPages = ceil($totalUsers / $limit);

// FETCH USERS
if ($isNumeric) {
    $stmt = mysqli_prepare($conn, "
        SELECT user_id, fullname, username, phoneNo, role 
        FROM users 
        WHERE user_id = ? 
        OR fullname LIKE ? 
        OR username LIKE ?
        LIMIT ?, ?
    ");

    mysqli_stmt_bind_param($stmt, "issii",
        $search, $searchQuery, $searchQuery,
        $offset, $limit
    );
} else {
    $stmt = mysqli_prepare($conn, "
        SELECT user_id, fullname, username, phoneNo, role 
        FROM users 
        WHERE fullname LIKE ? 
        OR username LIKE ?
        LIMIT ?, ?
    ");

    mysqli_stmt_bind_param($stmt, "ssii",
        $searchQuery, $searchQuery,
        $offset, $limit
    );
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// BUILD TABLE
$table = "<table class='table table-bordered table-striped'>";
$table .= "<thead class='table-primary'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Phone</th>
<th>Role</th>
<th>Action</th>
</tr></thead><tbody>";

if (empty($users)) {
    $table .= "<tr><td colspan='6' class='text-center'>No users found</td></tr>";
} else {
    foreach ($users as $user) {
        $table .= "<tr>";
        $table .= "<td>{$user['user_id']}</td>";
        $table .= "<td>" . htmlspecialchars($user['fullname']) . "</td>";
        $table .= "<td>" . htmlspecialchars($user['username']) . "</td>";
        $table .= "<td>" . htmlspecialchars($user['phoneNo']) . "</td>";

        // Role badge
        if ($user['role'] === 'Staff') {
            $table .= "<td><span class='badge bg-danger'>Staff</span></td>";
        } else {
            $table .= "<td><span class='badge bg-secondary'>Customers</span></td>";
        }

        $table .= "<td>
            <a href='edit_users.php?user_id={$user['user_id']}' class='btn btn-sm btn-warning'>Edit</a>";

        if ($user['user_id'] != $_SESSION['user_id']) {
            $table .= " <a href='delete_user.php?user_id={$user['user_id']}' class='btn btn-sm btn-danger'>Delete</a>";
        }

        $table .= "</td></tr>";
    }
}

$table .= "</tbody></table>";

// PAGINATION
$pagination = "";

for ($i = 1; $i <= $totalPages; $i++) {
    $active = ($i == $page) ? "btn-dark" : "btn-primary";
    $pagination .= "<button class='btn btn-sm $active m-1' onclick='goToPage($i)'>$i</button>";
}

// RETURN JSON
echo json_encode([
    "table" => $table,
    "pagination" => $pagination
]);
?>