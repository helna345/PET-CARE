<?php
// fix_auth.php
$servername = "127.0.0.1";
$username = "root";
$password = ""; // Try empty first

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY ''";
if ($conn->query($sql) === TRUE) {
    echo "SUCCESS: Authentication method changed to mysql_native_password";
} else {
    echo "ERROR: " . $conn->error;
}

$conn->close();
?>