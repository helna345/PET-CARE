<?php
/**
 * delete_owner.php - Secure deletion logic for Pet Owners
 */
include 'db.php';

if (isset($_GET['id'])) {
    $owner_id = intval($_GET['id']);

    // Using prepared statement for security
    $stmt = $conn->prepare("DELETE FROM owners WHERE owner_id = ?");
    $stmt->bind_param("i", $owner_id);

    if ($stmt->execute()) {
        header("Location: manage_owners.php?msg=Owner record deleted successfully");
    }
    else {
        header("Location: manage_owners.php?msg=Error deleting record: " . urlencode($conn->error));
    }

    $stmt->close();
}
else {
    header("Location: manage_owners.php");
}

$conn->close();
?>
