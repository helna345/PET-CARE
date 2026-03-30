<?php
include 'db.php';
include 'header.php';

// Fetch advanced stats using Aggregate Functions
$stats = $conn->query("SELECT 
    (SELECT COUNT(*) FROM owners) as owners,
    (SELECT COUNT(*) FROM pets p JOIN owners o ON p.owner_id = o.owner_id) as pets,
    (SELECT COUNT(*) FROM vaccinations v JOIN pets p ON v.pet_id = p.pet_id JOIN owners o ON p.owner_id = o.owner_id) as vaccinations,
    (SELECT COUNT(*) FROM appointments a JOIN pets p ON a.pet_id = p.pet_id JOIN owners o ON p.owner_id = o.owner_id) as bookings
")->fetch_assoc();
?>

<div class="page-header">
    <h2>Pet Care Analytics Dashboard</h2>
    <p>Real-time overview of clinic data & management.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <p class="label">Total Owners</p>
        <h3 class="value"><?php echo $stats['owners']; ?></h3>
        <a href="manage_owners.php" class="link">Manage Owners →</a>
    </div>
    <div class="stat-card" style="border-left-color: #2196F3;">
        <p class="label">Total Pets</p>
        <h3 class="value"><?php echo $stats['pets']; ?></h3>
        <a href="manage_pets.php" class="link" style="color: #2196F3;">Manage Pets →</a>
    </div>
    <div class="stat-card" style="border-left-color: #FF9800;">
        <p class="label">Vaccinations</p>
        <h3 class="value"><?php echo $stats['vaccinations']; ?></h3>
        <a href="view_records.php" class="link" style="color: #FF9800;">View Report →</a>
    </div>
    <div class="stat-card" style="border-left-color: #9c27b0;">
        <p class="label">Total Bookings</p>
        <h3 class="value"><?php echo $stats['bookings']; ?></h3>
        <a href="manage_bookings.php" class="link" style="color: #9c27b0;">Manage Bookings →</a>
    </div>
    <div class="stat-card" style="border-left-color: #f44336;">
        <p class="label">Vaccination Due</p>
        <h3 class="value"><?php
$res_due = $conn->query("SELECT COUNT(*) as c FROM (
                SELECT p.pet_id 
                FROM pets p 
                LEFT JOIN vaccinations v ON p.pet_id = v.pet_id 
                GROUP BY p.pet_id 
                HAVING MAX(v.next_due_date) IS NULL OR MAX(v.next_due_date) < CURDATE()
            ) as due_pets");
echo $res_due ? $res_due->fetch_assoc()['c'] : 0;
?></h3>
        <a href="vaccination_due.php" class="link" style="color: #f44336;">View Priority List →</a>
    </div>
</div>

</div><!-- container end -->
</body>
</html>
