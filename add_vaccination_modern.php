<?php
include 'db.php';
include 'header.php';

$message = "";
$status_class = "";

// Handle pre-filled pet_id from GET
$pre_pet_id = $_GET['pet_id'] ?? null;
$pre_pet_name = "";

if ($pre_pet_id) {
    $stmt = $conn->prepare("SELECT pet_name FROM pets WHERE pet_id = ?");
    $stmt->bind_param("i", $pre_pet_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $pre_pet_name = $row['pet_name'];
    }
    $stmt->close();
}

// Fetch all pets for the dropdown
$pets_res = $conn->query("SELECT p.pet_id, p.pet_name, o.owner_name FROM pets p JOIN owners o ON p.owner_id = o.owner_id ORDER BY p.pet_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pet_id = $_POST['pet_id'];
    $vaccine_name = $_POST['vaccine_name'];
    $vaccination_date = $_POST['vaccination_date'];
    $next_due_date = $_POST['next_due_date'];

    // Secure insertion
    $sql = "INSERT INTO vaccinations (pet_id, vaccine_name, vaccination_date, next_due_date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Trigger will handle next_due_date if we pass NULL
    $ndd = !empty($next_due_date) ? $next_due_date : NULL;
    $stmt->bind_param("isss", $pet_id, $vaccine_name, $vaccination_date, $ndd);

    if ($stmt->execute()) {
        header("Location: view_records.php?msg=Vaccination added successfully!");
        exit();
    }
    else {
        $message = "Error: " . $conn->error;
        $status_class = "error";
    }
    $stmt->close();
}
?>

<div class="card" style="max-width: 500px; margin: 40px auto;">
    <div class="page-header" style="text-align: center;">
        <h2>Record Vaccination</h2>
        <?php if ($pre_pet_name): ?>
            <p>Administering to: <strong><?php echo htmlspecialchars($pre_pet_name); ?></strong></p>
        <?php
else: ?>
            <p>Enter clinical details for a new vaccination record.</p>
        <?php
endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $status_class; ?>"><?php echo $message; ?></div>
    <?php
endif; ?>

    <form action="" method="POST" class="compact-form">
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Select Pet</label>
            <select name="pet_id" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
                <option value="">-- Choose Pet --</option>
                <?php while ($row = $pets_res->fetch_assoc()): ?>
                    <option value="<?php echo $row['pet_id']; ?>" <?php echo($pre_pet_id == $row['pet_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row['pet_name'] . " (" . $row['owner_name'] . ")"); ?>
                    </option>
                <?php
endwhile; ?>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Vaccine Name</label>
            <input type="text" name="vaccine_name" placeholder="e.g. Parvovirus, Rabies" required 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Date Administered</label>
            <input type="date" name="vaccination_date" value="<?php echo date('Y-m-d'); ?>" required 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Next Due Date</label>
            <input type="date" name="next_due_date" 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
            <small style="color: #666;">Leave blank for 1-year auto-calculation.</small>
        </div>

        <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 1rem;">Save Record</button>
    </form>

    <div style="text-align: center; margin-top: 25px;">
        <a href="dashboard_modern.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">← Back to Dashboard</a>
    </div>
</div>

</div><!-- container end -->
</body>
</html>
