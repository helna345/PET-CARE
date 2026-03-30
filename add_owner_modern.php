<?php
include 'db.php';
include 'header.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_name = $_POST['owner_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // Secure insertion using prepared statements
    $sql = "INSERT INTO owners (owner_name, phone, email, address) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $owner_name, $phone, $email, $address);

    if ($stmt->execute()) {
        header("Location: dashboard_modern.php?status=success");
        exit();
    } else {
        $message = "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

<div class="card" style="max-width: 500px; margin: 20px auto;">
    <div class="page-header" style="text-align: center;">
        <h2>Add New Pet Owner</h2>
        <p>Enter owner details below to register.</p>
    </div>

    <?php if ($message): ?>
        <div class="alert <?php echo strpos($message, 'Error') === false ? 'alert-success' : 'alert-error'; ?>">
            <?php echo $message; ?>
        </div>
        <?php
    endif; ?>

    <form action="" method="POST" class="compact-form">
        <div style="margin-bottom: 20px;">
            <label for="owner_name"
                style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Owner Name</label>
            <input type="text" id="owner_name" name="owner_name" placeholder="Enter full name" required
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="phone" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Phone
                Number</label>
            <input type="tel" id="phone" name="phone" placeholder="9876543210" required pattern="[0-9]{10}"
                maxlength="10" title="Please enter a valid 10-digit phone number"
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Email
                Address</label>
            <input type="email" id="email" name="email" placeholder="example@email.com" required
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="address"
                style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Address</label>
            <textarea id="address" name="address" placeholder="Enter physical address"
                style="width: 100%; height: 80px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa; resize: none;"></textarea>
        </div>

        <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 1rem;">Save Owner Data</button>
    </form>

    <div style="text-align: center; margin-top: 25px;">
        <a href="dashboard_modern.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">←
            Back to Dashboard</a>
    </div>
</div>

</div><!-- container end from header.php -->
</body>

</html>