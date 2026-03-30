<?php
include 'db.php';
include 'header.php';

// Fetch data directly from the MySQL VIEW
$sql = "SELECT * FROM vaccination_report_view ORDER BY vaccination_date DESC";
$records = $conn->query($sql);
?>

<div class="page-header">
    <h2>Full Vaccination Report</h2>
    <p>Complete record of clinical vaccination history for all registered pets.</p>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Owner</th>
                <th>Pet</th>
                <th>Species</th>
                <th>Vaccine</th>
                <th>Administered</th>
                <th>Next Due</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $records->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
                <td><strong><?php echo htmlspecialchars($row['pet_name']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['species']); ?></td>
                <td><span class="badge" style="background: #e1f5fe; color: #0288d1;"><?php echo htmlspecialchars($row['vaccine_name'] ?? 'N/A'); ?></span></td>
                <td><?php echo date('M d, Y', strtotime($row['vaccination_date'])); ?></td>
                <td>
                    <?php if ($row['next_due_date']): ?>
                        <strong style="color: #4CAF50;"><?php echo date('M d, Y', strtotime($row['next_due_date'])); ?></strong>
                    <?php
    else: ?>
                        <span style="color: #ccc;">---</span>
                    <?php
    endif; ?>
                </td>
                <td style="text-align: center;">
                    <a href="edit_vaccination.php?id=<?php echo $row['record_id']; ?>" 
                       style="color: #2196F3; text-decoration: none; font-weight: 600; font-size: 0.85rem;">Update</a>
                </td>
            </tr>
            <?php
endwhile; ?>
            <?php if ($records->num_rows == 0): ?>
                <tr><td colspan="7" style="text-align: center; padding: 40px; color: #999;">No vaccination records found.</td></tr>
            <?php
endif; ?>
        </tbody>
    </table>
</div>

</div>
</body>
</html>
