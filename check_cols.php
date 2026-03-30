<?php
include 'db.php';
$res = $conn->query("SHOW COLUMNS FROM vaccinations");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        echo $r['Field'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
