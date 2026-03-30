<?php
include 'db.php';
if ($conn->connect_error) {
    echo "FAIL: " . $conn->connect_error;
} else {
    echo "SUCCESS: " . $conn->host_info;
}
?>