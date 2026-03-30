<?php
include 'db.php';
include 'header.php';

// Logic to find pets needing vaccination:
// 1. Pets with an overdue next_due_date in the 'vaccinations' table
// 2. Pets that have NO entry in the 'vaccinations' table at all

$sql = "SELECT p.pet_id, p.pet_name, p.species, o.owner_name, 
        MAX(v.next_due_date) as latest_due,
        CASE 
            WHEN MAX(v.next_due_date) IS NULL THEN 'Never Vaccinated'
            WHEN MAX(v.next_due_date) < CURDATE() THEN 'Overdue'
            ELSE 'Due Soon'
        END as health_status
        FROM pets p
        JOIN owners o ON p.owner_id = o.owner_id
        LEFT JOIN vaccinations v ON p.pet_id = v.pet_id
        GROUP BY p.pet_id
        HAVING health_status IN ('Never Vaccinated', 'Overdue')
        ORDER BY latest_due ASC";

$result = $conn->query($sql);
?>

<div class="page-header">
    <h2>⚠️ Vaccination Due List</h2>
    <p>Pets requiring immediate clinical attention based on vaccination history.</p>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Pet Name</th>
                <th>Owner</th>
                <th>Status</th>
                <th>Last Due Date</th>
                <th style="text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['pet_name']); ?></strong> (<?php echo htmlspecialchars($row['species']); ?>)</td>
                        <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
                        <td>
                            <?php
        $status = $row['health_status'];
        $color = ($status == 'Overdue') ? '#f44336' : '#FF9800';
?>
                            <span class="badge" style="background: <?php echo $color; ?>15; color: <?php echo $color; ?>; font-weight: bold;">
                                <?php echo $status; ?>
                            </span>
                        </td>
                        <td>
                            <?php echo($row['latest_due']) ? date('M d, Y', strtotime($row['latest_due'])) : '<span style="color: #ccc;">No History</span>'; ?>
                        </td>
                        <td style="text-align: center;">
                            <a href="add_vaccination_modern.php?pet_id=<?php echo $row['pet_id']; ?>" 
                               class="btn" style="padding: 6px 12px; font-size: 0.8rem;">Vaccinate Now</a>
                        </td>
                    </tr>
                <?php
    endwhile; ?>
            <?php
else: ?>
                <tr><td colspan="5" style="text-align: center; padding: 40px; color: #999;">All pets are currently up to date! 🟢</td></tr>
            <?php
endif; ?>
        </tbody>
    </table>
</div>

<div style="margin-top: 30px; text-align: center;">
    <a href="dashboard_modern.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">← Back to Dashboard</a>
</div>

</div><!-- container end -->
</body>
</html>
