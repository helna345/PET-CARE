<?php
include 'db.php';
session_start();

$email = 'jerin@gmail.com';
$password = 'client123';

$stmt = $conn->prepare("SELECT owner_id, owner_name, password FROM owners WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($password === $row['password']) {
        echo "LOGIN_SUCCESS: Owner=" . $row['owner_name'] . " ID=" . $row['owner_id'];
    } else {
        echo "LOGIN_FAIL: Password mismatch";
    }
} else {
    echo "LOGIN_FAIL: User not found";
}
?>