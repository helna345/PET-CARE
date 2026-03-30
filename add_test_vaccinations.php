<?php
include 'db.php';

// Get all pet IDs
$pets = [];
$res = $conn->query("SELECT pet_id FROM pets ORDER BY pet_id");
if ($res) while ($r = $res->fetch_assoc()) $pets[] = $r['pet_id'];

if (empty($pets)) die("No pets found.\n");

$vaccines = [
    "Rabies", "Distemper", "Parvovirus", "Hepatitis", "Leptospirosis",
    "Bordetella", "FVRCP", "FeLV", "Coronavirus", "DHPPI", "rabies",
    "Influenza", "Parainfluenza", "Adenovirus", "Rotavirus"
];

$count = 0;
for ($i = 0; $i < 20; $i++) {
    $pet_id = $pets[array_rand($pets)];
    $vaccine = $vaccines[array_rand($vaccines)];

    // Random vaccination date in past
    $day   = rand(1, 28);
    $month = rand(1, 12);
    $year  = rand(2024, 2025);
    $vacc_date  = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);

    // next_due_date = 1 year later
    $next_due = ($year + 1) . "-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);

    $stmt = $conn->prepare("INSERT INTO vaccinations (pet_id, vaccine_name, vaccination_date, next_due_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $pet_id, $vaccine, $vacc_date, $next_due);
    if ($stmt->execute()) $count++;
}

echo "Successfully added $count vaccination records.\n";
?>
