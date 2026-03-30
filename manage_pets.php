<?php
/**
 * manage_pets.php - Modified to show all records ordered by latest first
 */
include 'db.php';
include 'header.php';

// Handle Delete
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    // Step 1: Delete vaccination records first (to satisfy the trigger)
    $stmt1 = $conn->prepare("DELETE FROM vaccinations WHERE pet_id = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();

    // Step 2: Now delete the pet safely
    $stmt2 = $conn->prepare("DELETE FROM pets WHERE pet_id = ?");
    $stmt2->bind_param("i", $id);
    if ($stmt2->execute()) {
        header("Location: manage_pets.php?msg=Pet record removed successfully");
        exit();
    } else {
        $stmt2->close();
        header("Location: manage_pets.php?err=" . urlencode($stmt2->error));
        exit();
    }
}

// 1. Updated JOIN Query to include Vaccination Status
$sql = "SELECT p.pet_id, p.pet_name, p.species, p.age, o.owner_name,
        (SELECT MAX(next_due_date) FROM vaccinations WHERE pet_id = p.pet_id) as latest_due
        FROM pets p 
        LEFT JOIN owners o ON p.owner_id = o.owner_id 
        ORDER BY p.pet_id DESC";

$result = $conn->query($sql);
?>

<div class="page-header">
    <h2>Pet Registry</h2>
    <p>View and manage registered pets and their health status.</p>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_GET['msg']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['err'])): ?>
    <div class="alert alert-error" style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #d32f2f;">
        <strong>Wait!</strong> <?php echo htmlspecialchars($_GET['err']); ?>
    </div>
<?php endif; ?>

<div class="card">
    <div style="text-align: right; margin-bottom: 20px;">
        <a href="add_pet_secure.php" class="btn">+ Register New Pet</a>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Species</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
if ($result && $result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
        // Determine Health Status
        $due = $row['latest_due'];
        if (!$due) {
            $status = "Never Vaccinated";
            $color = "#FF9800";
        }
        elseif (strtotime($due) < time()) {
            $status = "Overdue";
            $color = "#f44336";
        }
        else {
            $status = "Up to Date";
            $color = "#4CAF50";
        }
?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($row['pet_name'] ?? ''); ?></strong><br>
                        <small style="color: #666;"><?php echo htmlspecialchars($row['age'] ?? ''); ?> yrs old</small>
                    </td>
                    <td><?php echo htmlspecialchars($row['species'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['owner_name'] ?? 'Unknown Owner'); ?></td>
                    <td>
                        <span class="badge" style="background: <?php echo $color; ?>15; color: <?php echo $color; ?>; font-weight: bold;">
                            <?php echo $status; ?>
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <a href="add_vaccination_modern.php?pet_id=<?php echo $row['pet_id']; ?>" style="color: #4CAF50; text-decoration: none; font-weight: 600; margin-right: 12px;">Vaccinate</a>
                        <a href="edit_pet.php?id=<?php echo $row['pet_id']; ?>" style="color: #2196F3; text-decoration: none; font-weight: 600; margin-right: 12px;">Edit</a>
                        <a href="manage_pets.php?delete_id=<?php echo $row['pet_id']; ?>" style="color: #cc0000; text-decoration: none; font-weight: 600;">Remove</a>
                    </td>
                </tr>
                <?php
    endwhile;
else:
?>
                    <tr><td colspan="5" style="text-align: center; padding: 40px; color: #999;">No pet records found in the registry.</td></tr>
                <?php
endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 30px; text-align: center;">
    <a href="dashboard.php" style="color: #666; text-decoration: none; font-weight: 600;">← Back to Dashboard</a>
</div>

</div> <!-- Container end -->
</body>
</html>
