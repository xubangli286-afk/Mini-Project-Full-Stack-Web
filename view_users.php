<?php
session_start();
require "conn.php";

// Restrict access to staff only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<style>
    body {
        background-color: #90caf9;
    }
</style>

<body class="d-flex flex-column min-vh-100">

<?php include "header.php"; ?>

<main class="flex-fill container my-4">
    <h3 class="mb-4">All Users</h3>
	
	<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="Search user ID or name">
	</div>

    <!-- AJAX table will load here -->
    <div class="card p-3">
        <div id="userTable"></div>
    </div>

    <!-- Pagination buttons -->
    <div id="pagination" class="mt-3 text-center"></div>
</main>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AJAX SCRIPT -->
<script>
let currentPage = 1;

function loadUsers(page = 1) {
    currentPage = page;
    let search = document.getElementById("searchInput").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "fetch_users.php?page=" + page + "&search=" + encodeURIComponent(search), true);

    xhr.onload = function () {
        if (this.status === 200) {
            var data = JSON.parse(this.responseText);

            document.getElementById("userTable").innerHTML = data.table;
            document.getElementById("pagination").innerHTML = data.pagination;
        }
    };

    xhr.send();
}

// Load first page
loadUsers();

// Pagination
function goToPage(page) {
    loadUsers(page);
}

// Live search (auto trigger while typing)
document.getElementById("searchInput").addEventListener("keyup", function () {
    loadUsers(1); // reset to page 1 when searching
});
</script>

</body>
</html>