<?php
/**
 * manage_owners.php - Updated Owner Registry (Removed Created At)
 */
include 'db.php';
include 'header.php';

// 1. Remove created_at from SQL query - selecting specific columns
$sql = "SELECT owner_id, owner_name, phone, email FROM owners ORDER BY owner_id DESC";
$result = $conn->query($sql);

// 9. Proper error handling to avoid fetch_assoc() errors
if (!$result) {
    $error_msg = "Error fetching owners: " . $conn->error;
}
?>

<div class="page-header">
    <h2>Pet Owners Registry</h2>
    <p>View and manage pet owner information.</p>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_GET['msg']); ?>
    </div>
<?php
endif; ?>

<?php if (isset($error_msg)): ?>
    <div style="background-color: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ffcdd2;">
        <?php echo $error_msg; ?>
    </div>
<?php
endif; ?>

<div class="card">
    <div style="text-align: right; margin-bottom: 20px;">
        <a href="add_owner_modern.php" class="btn">+ Add New Owner</a>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <!-- 2. Removed created_at from table header -->
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
// Check if $result is valid before fetch_assoc
if ($result && $result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>
                <tr>
                    <td><?php echo $row['owner_id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['owner_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <!-- 3. Removed $row['created_at'] from PHP code -->
                    <td style="text-align: center;">
                        <!-- 6. Kept Edit and Delete buttons working -->
                        <a href="edit_owner.php?id=<?php echo $row['owner_id']; ?>" style="color: #2196F3; text-decoration: none; font-weight: 600; margin-right: 10px;">Edit</a>
                        <a href="delete_owner.php?id=<?php echo $row['owner_id']; ?>" style="color: #f44336; text-decoration: none; font-weight: 600;">Delete</a>
                    </td>
                </tr>
                <?php
    endwhile;
else:
?>
                <!-- 4. Fixed colspan value (now 5 columns total) -->
                <tr><td colspan="5" style="text-align: center; padding: 40px; color: #999;">No owners found in the registry.</td></tr>
            <?php
endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div> <!-- Container end -->
</body>
</html>
