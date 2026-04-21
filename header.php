<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$current = basename($_SERVER['PHP_SELF']);
?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">
    <span class="navbar-brand">Dungun Museum System</span>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar buttons -->
    <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Customers'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current == 'booking.php' ? 'active' : '' ?>" href="booking.php">
                        Book Tickets
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current == 'history.php' ? 'active' : '' ?>" href="history.php">
                        My Tickets
                    </a>
                </li>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Staff'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current == 'admin_dashboard.php' ? 'active' : '' ?>" href="admin_dashboard.php">
                        Admin Dashboard
                    </a>
                </li>
				
				<li class="nav-item">
                    <a class="nav-link <?= $current == 'view_users.php' ? 'active' : '' ?>" href="view_users.php">
                        View Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current == 'customers_tickets.php' ? 'active' : '' ?>" href="customers_tickets.php">
                        Ticket Processing
                    </a>
                </li>
				<li class="nav-item">
                    <a class="nav-link <?= $current == 'sales_report.php' ? 'active' : '' ?>" href="sales_report.php">
                        Sales Report
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>

        </ul>
    </div>
</div>
</nav>

<!-- Banner -->
<div class="banner" style="height:220px; background:url('images/museum_banner.jpg') center/cover; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:28px; text-shadow:2px 2px 5px black;">
    Museum Ticket Booking System
</div>