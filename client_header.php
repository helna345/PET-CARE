<?php
// client_header.php - Dedicated Navigation for Pet Owners
session_start();
if (!isset($_SESSION['owner_id'])) {
    header("Location: login.php");
    exit();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care | User Portal</title>
    <link rel="stylesheet" href="theme.css">
    <style>
        .client-nav {
            background: #4CAF50;
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .client-nav .logo {
            font-size: 1.4rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .client-nav .nav-links {
            display: flex;
            gap: 25px;
        }

        .client-nav .nav-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .client-nav .nav-links a:hover,
        .client-nav .nav-links a.active {
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
    </style>
</head>

<body>
    <nav class="client-nav">
        <a href="index.php" class="logo">🐾 User Portal</a>
        <div class="nav-links">
            <a href="book_appointment.php"
                class="<?php echo ($current_page == 'book_appointment.php') ? 'active' : ''; ?>">Book Appointment</a>
            <a href="logout.php" style="opacity: 0.8;">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <h2 style="color: #333; margin-top: 0;">User Portal</h2>
        </div>