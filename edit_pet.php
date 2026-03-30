<?php
include 'db.php';
include 'header.php';

$id = $_GET['id'];
$message = "";

// Fetch current pet data
$stmt = $conn->prepare("SELECT * FROM pets WHERE pet_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pet = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch owners for dropdown
$owners = $conn->query("SELECT owner_id, owner_name FROM owners ORDER BY owner_name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_POST['owner_id'];
    $name = $_POST['pet_name'];
    $species = $_POST['species'];
    $age = $_POST['age'];

    $upd = $conn->prepare("UPDATE pets SET owner_id=?, pet_name=?, species=?, age=? WHERE pet_id=?");
    $upd->bind_param("issii", $owner_id, $name, $species, $age, $id);

    if ($upd->execute()) {
        header("Location: manage_pets.php?msg=Pet record updated");
        exit();
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<div class="card"
    style="max-width: 500px; margin: 40px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
    <h2 style="text-align: center; margin-bottom: 30px;">Edit Pet Record</h2>

    <?php if ($message): ?>
        <div class="alert alert-error"><?php echo $message; ?></div>
        <?php
    endif; ?>

    <form action="" method="POST">
        <label>Assigned Owner</label>
        <select name="owner_id" required
            style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px;">
            <?php while ($o = $owners->fetch_assoc()): ?>
                <option value="<?php echo $o['owner_id']; ?>" <?php if ($o['owner_id'] == $pet['owner_id'])
                       echo 'selected'; ?>>
                    <?php echo htmlspecialchars($o['owner_name']); ?>
                </option>
                <?php
            endwhile; ?>
        </select>

        <label>Pet Name</label>
        <input type="text" name="pet_name" value="<?php echo htmlspecialchars($pet['pet_name']); ?>" required
            style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px;">

        <label>Species</label>
        <select name="species" required
            style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px;">
            <option value="Dog" <?php echo $pet['species'] == 'Dog' ? 'selected' : ''; ?>>Dog</option>
            <option value="Cat" <?php echo $pet['species'] == 'Cat' ? 'selected' : ''; ?>>Cat</option>
            <option value="Bird" <?php echo $pet['species'] == 'Bird' ? 'selected' : ''; ?>>Bird</option>
            <option value="Rabbit" <?php echo $pet['species'] == 'Rabbit' ? 'selected' : ''; ?>>Rabbit</option>
            <option value="Other" <?php echo $pet['species'] == 'Other' ? 'selected' : ''; ?>>Other</option>
        </select>

        <label>Age</label>
        <input type="number" name="age" value="<?php echo $pet['age']; ?>" required
            style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px;">

        <button type="submit" class="btn" style="width: 100%; cursor: pointer; border: none;">Update Pet</button>
    </form>

    <div style="text-align: center; margin-top: 20px;">
        <a href="manage_pets.php" style="color: #666; text-decoration: none; font-size: 0.9rem;">Cancel</a>
    </div>
</div>

</div>
</body>

</html>