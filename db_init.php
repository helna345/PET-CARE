<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$port = 3307;

$conn = new mysqli($servername, $username, $password, "", $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($conn->query("CREATE DATABASE IF NOT EXISTS pet_care_db") === TRUE) {
    echo "Database created successfully\n";
} else {
    echo "Error creating database: " . $conn->error . "\n";
}
$conn->select_db("pet_care_db");
$schema = file_get_contents("schema.sql");
// Split by ; but handle multi-line if any (schema.sql is simple enough)
$queries = explode(";", $schema);
foreach ($queries as $query) {
    if (trim($query)) {
        if (!$conn->query($query)) {
            echo "Error running query: " . $conn->error . "\n";
        }
    }
}
echo "Schema applied successfully\n";
?>
