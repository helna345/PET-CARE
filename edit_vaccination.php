<?php
include 'db.php';
include 'header.php';

$message = "";
$record_id = $_GET['id'] ?? null;

if (!$record_id) {
    header("Location: view_records.php");
    exit();
}

// Fetch current record data
$sql = "SELECT v.*, p.pet_name FROM vaccinations v JOIN pets p ON v.pet_id = p.pet_id WHERE v.record_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $record_id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    header("Location: view_records.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vaccine_name = $_POST['vaccine_name'];
    $vaccination_date = $_POST['vaccination_date'];
    $next_due_date = $_POST['next_due_date'];

    // Update the record
    $update_sql = "UPDATE vaccinations SET vaccine_name = ?, vaccination_date = ?, next_due_date = ? WHERE record_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssi", $vaccine_name, $vaccination_date, $next_due_date, $record_id);

    if ($update_stmt->execute()) {
        header("Location: view_records.php?msg=Vaccination updated successfully");
        exit();
    }
    else {
        $message = "Error: " . $conn->error;
    }
    $update_stmt->close();
}
?>

<div class="card" style="max-width: 500px; margin: 20px auto;">
    <div class="page-header" style="text-align: center;">
        <h2>Update Vaccination</h2>
        <p>Modifying records for: <strong><?php echo htmlspecialchars($record['pet_name']); ?></strong></p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-error">
            <?php echo $message; ?>
        </div>
    <?php
endif; ?>

    <form action="" method="POST" class="compact-form">
        <div style="margin-bottom: 20px;">
            <label for="vaccine_name" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Vaccine Name</label>
            <input type="text" id="vaccine_name" name="vaccine_name" value="<?php echo htmlspecialchars($record['vaccine_name']); ?>" required 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="vaccination_date" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Administered Date</label>
            <input type="date" id="vaccination_date" name="vaccination_date" value="<?php echo $record['vaccination_date']; ?>" required
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="next_due_date" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Next Due Date</label>
            <input type="date" id="next_due_date" name="next_due_date" value="<?php echo $record['next_due_date']; ?>"
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
            <small style="color: #666;">Leave blank to auto-calculate (1 year after administered date).</small>
        </div>

        <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 1rem;">Update Record</button>
    </form>

    <div style="text-align: center; margin-top: 25px;">
        <a href="view_records.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">← Back to Records</a>
    </div>
</div>

</div><!-- container end -->
</body>
</html>
