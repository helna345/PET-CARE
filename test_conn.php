<?php
$conn1 = @new mysqli("127.0.0.1", "root", "", "pet_care_db", 3307);
var_dump("3307 without password: " . ($conn1->connect_error ? $conn1->connect_error : "Success"));

$conn2 = @new mysqli("127.0.0.1", "root", "", "pet_care_db", 3306);
var_dump("3306 without password: " . ($conn2->connect_error ? $conn2->connect_error : "Success"));
?>