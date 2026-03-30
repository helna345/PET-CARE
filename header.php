<?php
// header.php - Modern Top Horizontal Navigation with Auth
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="theme.css">
    <title>Pet Care System</title>
</head>

<body>
    <nav class="navbar">
        <a href="index.php" class="nav-brand">🐾 Pet Care</a>
        <div class="nav-links">
            <a href="dashboard_modern.php"
                class="<?php echo ($current_page == 'dashboard_modern.php') ? 'active' : ''; ?>">Dashboard</a>
            <a href="manage_owners.php"
                class="<?php echo ($current_page == 'manage_owners.php') ? 'active' : ''; ?>">Owners</a>
            <a href="manage_pets.php"
                class="<?php echo ($current_page == 'manage_pets.php') ? 'active' : ''; ?>">Pets</a>
            <a href="manage_bookings.php"
                class="<?php echo ($current_page == 'manage_bookings.php' || $current_page == 'book_appointment.php') ? 'active' : ''; ?>">Bookings</a>
            <a href="view_records.php"
                class="<?php echo ($current_page == 'view_records.php') ? 'active' : ''; ?>">Vaccinations</a>
            <a href="reports.php" class="<?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">Reports</a>
            <a href="logout.php" style="opacity: 0.7;">Logout</a>
        </div>
    </nav>
    <div class="container">