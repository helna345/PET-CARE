<?php
include 'db.php';

$sql = file_get_contents('upgrade_schema.sql');

// Split by semicolon but be careful with DELIMITER
// Since the script has DELIMITER //, we'll run it as a multi-query or handle it specifically.
if ($conn->multi_query($sql)) {
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    echo "SUCCESS: Schema updated including admins table.";
} else {
    echo "ERROR: " . $conn->error;
}
?>