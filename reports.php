<?php
include 'db.php';
include 'header.php';

// Demonstrate Aggregate Functions
$stats = [];

// Total Counts with error handling
$res_owners = $conn->query("SELECT COUNT(*) as c FROM owners");
$stats['total_owners'] = ($res_owners) ? $res_owners->fetch_assoc()['c'] : 0;

$res_pets = $conn->query("SELECT COUNT(*) as c FROM pets");
$stats['total_pets'] = ($res_pets) ? $res_pets->fetch_assoc()['c'] : 0;

$res_vax = $conn->query("SELECT COUNT(*) as c FROM vaccinations");
$stats['total_vax'] = ($res_vax) ? $res_vax->fetch_assoc()['c'] : 0;

// AVG(), MAX(), MIN() with error handling
$res_age = $conn->query("SELECT AVG(age) as av, MAX(age) as mx, MIN(age) as mn FROM pets");
$age_stats = ($res_age) ? $res_age->fetch_assoc() : ['av' => 0, 'mx' => 0, 'mn' => 0];

// GROUP BY: Vaccinations per pet
$group_vax = $conn->query("SELECT p.pet_name, COUNT(v.record_id) as v_count 
                          FROM pets p 
                          LEFT JOIN vaccinations v ON p.pet_id = v.pet_id 
                          GROUP BY p.pet_id 
                          ORDER BY v_count DESC LIMIT 5");

// Fetch data directly from the MySQL VIEW (Fix for Undefined variable $records)
$sql_records = "SELECT * FROM vaccination_report_view ORDER BY vaccination_date DESC";
$records = $conn->query($sql_records);
?>

<div class="page-header">
    <h2>Analytics & Statistics</h2>
    <p>Clinic activity and pet data analysis.</p>
</div>

<div class="stats-grid">
    <div class="stat-card" style="border-left-color: #9c27b0;">
        <p class="label">AVG PET AGE</p>
        <h3 class="value"><?php echo number_format($age_stats['av'] ?? 0, 1); ?></h3>
    </div>
    <div class="stat-card" style="border-left-color: #e91e63;">
        <p class="label">MAX AGE</p>
        <h3 class="value"><?php echo $age_stats['mx'] ?? 0; ?></h3>
    </div>
    <div class="stat-card" style="border-left-color: #607d8b;">
        <p class="label">MIN AGE</p>
        <h3 class="value"><?php echo $age_stats['mn'] ?? 0; ?></h3>
    </div>
</div>

<div class="page-header" style="margin-top: 50px;">
    <h2>Vaccination Summary</h2>
    <p>Comprehensive report generated from the vaccination view.</p>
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
            </tr>
        </thead>
        <tbody>
            <?php
// Prevent fetch_assoc() from running if the query returns FALSE
if ($records && $records->num_rows > 0):
    while ($row = $records->fetch_assoc()):
?>
            <tr>
                <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
                <td><strong><?php echo htmlspecialchars($row['pet_name']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['species']); ?></td>
                <td><span class="badge" style="background: #e1f5fe; color: #0288d1;"><?php echo htmlspecialchars($row['vaccine_name'] ?? 'N/A'); ?></span></td>
                <td><?php echo($row['vaccination_date']) ? date('M d, Y', strtotime($row['vaccination_date'])) : '---'; ?></td>
                <td>
                    <?php if (isset($row['next_due_date']) && $row['next_due_date']): ?>
                        <strong style="color: #4CAF50;"><?php echo date('M d, Y', strtotime($row['next_due_date'])); ?></strong>
                    <?php
        else: ?>
                        <span style="color: #ccc;">---</span>
                    <?php
        endif; ?>
                </td>
            </tr>
            <?php
    endwhile;
else:
?>
                <tr><td colspan="6" style="text-align: center; padding: 40px; color: #999;">No records found.</td></tr>
            <?php
endif; ?>
        </tbody>
    </table>
</div>

</div><!-- container end -->
</body>
</html>
