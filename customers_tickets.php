<?php
session_start();
require "conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Staff') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ticket Processing</title>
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
    <h3 class="mb-4">Customer Tickets</h3>

    <!-- SEARCH -->
    <div class="mb-3 position-relative">

        <!-- USER INPUT (shows fullname OR booking id) -->
        <input type="text" id="searchTicket" class="form-control"
               placeholder="Search customer name or booking ID" autocomplete="off">

        <!-- HIDDEN REAL VALUE (booking_id used for search) -->
        <input type="hidden" id="selectedBookingId">

        <!-- DROPDOWN -->
        <div id="suggestBox" class="list-group position-absolute w-100"
             style="z-index:999;"></div>
    </div>

    <!-- TABLE -->
    <div class="card p-3">
        <div id="ticketTable"></div>
    </div>

    <!-- PAGINATION -->
    <div id="pagination" class="mt-3 text-center"></div>
</main>

<?php include "footer.php"; ?>

<script>
let currentPage = 1;
let searchTimeout = null;
let suggestTimeout = null;

/* =========================
   LOAD TABLE
========================= */
function loadTickets(page = 1) {
    currentPage = page;

    let bookingId = document.getElementById("selectedBookingId").value;
    let searchText = document.getElementById("searchTicket").value;

    fetch(`fetch_tickets.php?page=${page}&search=${encodeURIComponent(bookingId || searchText)}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById("ticketTable").innerHTML = data.table;
            document.getElementById("pagination").innerHTML = data.pagination;
        });
}

/* =========================
   INITIAL LOAD
========================= */
loadTickets();

/* =========================
   PAGINATION
========================= */
function goToPage(page) {
    loadTickets(page);
}

/* =========================
   MANUAL SEARCH (KEYUP)
========================= */
document.getElementById("searchTicket").addEventListener("keyup", function () {

    // if user edits manually, reset booking ID
    document.getElementById("selectedBookingId").value = "";

    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        loadTickets(1);
    }, 300);

});

/* =========================
   AUTOCOMPLETE
========================= */
document.getElementById("searchTicket").addEventListener("input", function () {

    let query = this.value;

    if (query.length < 1) {
        document.getElementById("suggestBox").innerHTML = "";
        return;
    }

    clearTimeout(suggestTimeout);

    suggestTimeout = setTimeout(() => {

        fetch("search_suggestions.php?term=" + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {

                let box = document.getElementById("suggestBox");
                box.innerHTML = "";

                data.forEach(item => {

                    let div = document.createElement("a");
                    div.classList.add("list-group-item", "list-group-item-action");

                    div.innerHTML = `
                        <b>${item.fullname}</b>
                        <small class="text-muted"> - Booking #${item.booking_id}</small>
                    `;

                    div.href = "#";

                    div.onclick = function (e) {
                        e.preventDefault();

                        // SHOW NAME IN INPUT
                        document.getElementById("searchTicket").value = item.fullname;

                        // STORE REAL VALUE (IMPORTANT)
                        document.getElementById("selectedBookingId").value = item.booking_id;

                        box.innerHTML = "";

                        loadTickets(1);
                    };

                    box.appendChild(div);
                });

            });

    }, 200);
});

/* CLOSE DROPDOWN */
document.addEventListener("click", function (e) {
    if (!document.getElementById("searchTicket").contains(e.target)) {
        document.getElementById("suggestBox").innerHTML = "";
    }
});
</script>

</body>
</html>