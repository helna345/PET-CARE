<?php
include 'db.php';
include 'header.php';

// Handle status updates
if (isset($_GET['update_id']) && isset($_GET['new_status'])) {
    $id = $_GET['update_id'];
    $status = $_GET['new_status'];
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_bookings.php?msg=Status updated successfully");
    exit();
}

// Fetch all appointments with JOINs
$sql = "SELECT a.appointment_id, p.pet_name, o.owner_name, v.vet_name, a.appointment_date, a.reason, a.status 
        FROM appointments a
        JOIN pets p ON a.pet_id = p.pet_id
        JOIN owners o ON p.owner_id = o.owner_id
        JOIN veterinarians v ON a.vet_id = v.vet_id
        ORDER BY a.appointment_date DESC";
$result = $conn->query($sql);
?>

<div class="page-header">
    <h2>📅 Manage Bookings</h2>
    <p>Monitor and update statuses for all scheduled pet clinical visits.</p>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_GET['msg']); ?>
    </div>
<?php
endif; ?>

<div class="card">
    <div style="text-align: right; margin-bottom: 20px;">
        <a href="book_appointment.php" class="btn">+ New Booking</a>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pet (Owner)</th>
                    <th>Veterinarian</th>
                    <th>Date & Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($row['pet_name']); ?></strong><br>
                                <small style="color: #666;"><?php echo htmlspecialchars($row['owner_name']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($row['vet_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['appointment_date'])); ?><br>
                                <small style="color: #666;"><?php echo date('h:i A', strtotime($row['appointment_date'])); ?></small>
                            </td>
                            <td><div style="max-width: 200px; font-size: 0.85rem; color: #555;"><?php echo htmlspecialchars($row['reason']); ?></div></td>
                            <td>
                                <?php
        $status = $row['status'];
        $bg = '#eee';
        $color = '#333';
        if ($status == 'Scheduled') {
            $bg = '#e3f2fd';
            $color = '#1976d2';
        }
        elseif ($status == 'Completed') {
            $bg = '#e8f5e9';
            $color = '#2e7d32';
        }
        elseif ($status == 'Cancelled') {
            $bg = '#ffebee';
            $color = '#c62828';
        }
?>
                                <span class="badge" style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>;">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($status == 'Scheduled'): ?>
                                    <a href="manage_bookings.php?update_id=<?php echo $row['appointment_id']; ?>&new_status=Completed" 
                                       style="color: #2e7d32; text-decoration: none; font-weight: 600; font-size: 0.8rem; margin-right: 10px;">Complete</a>
                                    <a href="manage_bookings.php?update_id=<?php echo $row['appointment_id']; ?>&new_status=Cancelled" 
                                       style="color: #f44336; text-decoration: none; font-weight: 600; font-size: 0.8rem;">Cancel</a>
                                <?php
        else: ?>
                                    <span style="color: #ccc; font-size: 0.8rem;">Finalized</span>
                                <?php
        endif; ?>
                            </td>
                        </tr>
                    <?php
    endwhile; ?>
                <?php
else: ?>
                    <tr><td colspan="6" style="text-align: center; padding: 40px; color: #999;">No bookings recorded yet.</td></tr>
                <?php
endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div><!-- container end -->
</body>
</html>
