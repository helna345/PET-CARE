<?php
// db.php - Database connection with basic error reporting
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "pet_care_db";

// Use port 3306 as default. If you changed your MySQL port in XAMPP, update it here.
$port = 3307;


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    // We catch the specific error "Connection refused" to provide a better tip
    if ($conn->connect_errno == 2002) {
        die("<h3>❌ MySQL Connection Error</h3>
             <p>The MySQL service is likely not running in your XAMPP Control Panel.</p>
             <p><b>Please open XAMPP and click 'Start' next to MySQL.</b></p>");
    }

    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for emoji and special character support
$conn->set_charset("utf8mb4");
?>