<?php
include 'db.php';
include 'client_header.php';

$message = "";
$success_booked = false;
$owner_id = $_SESSION['owner_id'];

// Verify owner exists in current DB (Prevents FK error after DB reseeding)
$verify_owner = $conn->prepare("SELECT owner_id FROM owners WHERE owner_id = ?");
$verify_owner->bind_param("i", $owner_id);
$verify_owner->execute();
if (!$verify_owner->get_result()->fetch_assoc()) {
    session_destroy();
    header("Location: login.php?msg=Session expired. Please login again.");
    exit();
}
$verify_owner->close();

$prefill_pet = isset($_GET['new_pet']) ? $_GET['new_pet'] : "";
$prefill_species = isset($_GET['species']) ? $_GET['species'] : "Other";

// Fetch Pets belonging only to this owner (for the datalist suggestions)
$pets_res = $conn->query("SELECT pet_id, pet_name, species FROM pets WHERE owner_id = $owner_id");
$vets_res = $conn->query("SELECT vet_id, vet_name, specialization FROM veterinarians");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pet_name = trim($_POST['pet_name']);
    $species = isset($_POST['species']) ? $_POST['species'] : 'Other';
    $vet_id = $_POST['vet_id'];
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];

    // 1. Check if pet exists for this owner, if not create it
    $pet_check = $conn->prepare("SELECT pet_id FROM pets WHERE pet_name = ? AND owner_id = ?");
    $pet_check->bind_param("si", $pet_name, $owner_id);
    $pet_check->execute();
    $res = $pet_check->get_result();

    if ($row = $res->fetch_assoc()) {
        $pet_id = $row['pet_id'];
    } else {
        // Create new pet record using provided or prefilled species
        $pet_add = $conn->prepare("INSERT INTO pets (pet_name, owner_id, species, age) VALUES (?, ?, ?, 1)");
        $pet_add->bind_param("sis", $pet_name, $owner_id, $species);
        $pet_add->execute();
        $pet_id = $pet_add->insert_id;
        $pet_add->close();
    }
    $pet_check->close();

    // 2. Insert Appointment
    $sql = "INSERT INTO appointments (pet_id, vet_id, appointment_date, reason, status) VALUES (?, ?, ?, ?, 'Scheduled')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $pet_id, $vet_id, $appointment_date, $reason);

    $success_booked = false;
    if ($stmt->execute()) {
        $success_booked = true;
    } else {
        $message = "Error: " . $conn->error;
    }
    $stmt->close();
}
?>

<div class="card" style="max-width: 600px; margin: 20px auto;">
    <?php if ($success_booked): ?>
        <div style="text-align: center; padding: 40px 20px;">
            <div style="font-size: 5rem; margin-bottom: 20px; animation: pop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                🎉</div>
            <h2 style="color: #4CAF50; margin-bottom: 10px;">Booking Successful!</h2>
            <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px;">
                Your appointment for <strong><?php echo htmlspecialchars($pet_name); ?></strong> has been scheduled.
                We look forward to seeing you soon!
            </p>

            <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
                <a href="book_appointment.php" class="btn"
                    style="background: #f4f4f4; color: #333; box-shadow: none; border: 1px solid #ddd;">Book Another</a>
                <a href="index.php" class="btn">Return Home</a>
            </div>
        </div>

        <style>
            @keyframes pop {
                0% {
                    transform: scale(0.5);
                    opacity: 0;
                }

                100% {
                    transform: scale(1);
                    opacity: 1;
                }
            }
        </style>
    <?php else: ?>
        <div class="page-header" style="text-align: center;">
            <h2>🐾 Online Booking</h2>
            <p>Schedule an appointment with our specialist veterinarians.</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-error">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="compact-form">
            <div style="margin-bottom: 20px;">
                <label for="pet_name" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Pet
                    Name</label>
                <input type="text" name="pet_name" id="pet_name" list="existing-pets"
                    value="<?php echo htmlspecialchars($prefill_pet); ?>" placeholder="Type your pet's name" required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
                <datalist id="existing-pets">
                    <?php while ($row = $pets_res->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($row['pet_name']); ?>">
                        <?php endwhile; ?>
                </datalist>
            <div style="margin-bottom: 20px;">
                <label for="species" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Species</label>
                <select name="species" id="species" required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
                    <option value="Dog" <?php echo $prefill_species == 'Dog' ? 'selected' : ''; ?>>Dog</option>
                    <option value="Cat" <?php echo $prefill_species == 'Cat' ? 'selected' : ''; ?>>Cat</option>
                    <option value="Bird" <?php echo $prefill_species == 'Bird' ? 'selected' : ''; ?>>Bird</option>
                    <option value="Rabbit" <?php echo $prefill_species == 'Rabbit' ? 'selected' : ''; ?>>Rabbit</option>
                    <option value="Other" <?php echo $prefill_species == 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="vet_id" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Select
                    Veterinarian</label>
                <select name="vet_id" id="vet_id" required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
                    <option value="">-- Choose Specialist --</option>
                    <?php while ($row = $vets_res->fetch_assoc()): ?>
                        <option value="<?php echo $row['vet_id']; ?>">
                            <?php echo htmlspecialchars($row['vet_name'] . " - " . $row['specialization']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="appointment_date"
                    style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Appointment Date &
                    Time</label>
                <input type="datetime-local" id="appointment_date" name="appointment_date" required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="reason" style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Reason
                    for Visit</label>
                <textarea id="reason" name="reason" placeholder="Briefly describe the clinical concern..."
                    style="width: 100%; height: 80px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa; resize: none;"></textarea>
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 1rem;">Confirm Booking</button>
        </form>

        <div style="text-align: center; margin-top: 25px;">
            <a href="index.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">← Return to
                Home</a>
        </div>
    <?php endif; ?>
</div>

</div><!-- container end -->
</body>

</html>