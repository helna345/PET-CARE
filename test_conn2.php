<?php
ini_set('display_errors', 1);
$conn = @new mysqli("127.0.0.1", "root", "", "pet_care_db", 3307);
echo "3307: " . ($conn->connect_error ? $conn->connect_error : "Success");
echo "<br>";
$conn2 = @new mysqli("127.0.0.1", "root", "", "pet_care_db", 3306);
echo "3306: " . ($conn2->connect_error ? $conn2->connect_error : "Success");
?>