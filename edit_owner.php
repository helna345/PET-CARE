<?php
include 'db.php';
include 'header.php';

$id = $_GET['id'];
$message = "";

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM owners WHERE owner_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$owner = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['owner_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $upd = $conn->prepare("UPDATE owners SET owner_name=?, phone=?, email=?, address=? WHERE owner_id=?");
    $upd->bind_param("ssssi", $name, $phone, $email, $address, $id);

    if ($upd->execute()) {
        header("Location: manage_owners.php?msg=Owner updated successfully");
        exit();
    }
    else {
        $message = "Error updating: " . $conn->error;
    }
}
?>

<div class="card" style="max-width: 500px; margin: 40px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
    <h2 style="text-align: center; margin-bottom: 30px;">Edit Owner Profile</h2>

    <?php if ($message): ?>
        <div class="alert alert-error"><?php echo $message; ?></div>
    <?php
endif; ?>

    <form action="" method="POST">
        <label>Owner Name</label>
        <input type="text" name="owner_name" value="<?php echo htmlspecialchars($owner['owner_name']); ?>" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px;">

        <label>Phone Number</label>
        <input type="tel" name="phone" value="<?php echo htmlspecialchars($owner['phone']); ?>" required pattern="[0-9]{10}" maxlength="10" title="Please enter a valid 10-digit phone number" style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px;">

        <label>Email Address</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($owner['email']); ?>" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px;">

        <label>Address</label>
        <textarea name="address" style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px; height: 100px;"><?php echo htmlspecialchars($owner['address']); ?></textarea>

        <button type="submit" class="btn" style="width: 100%; cursor: pointer; border: none;">Save Changes</button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="manage_owners.php" style="color: #666; text-decoration: none; font-size: 0.9rem;">Cancel</a>
    </div>
</div>

</div>
</body>
</html>
