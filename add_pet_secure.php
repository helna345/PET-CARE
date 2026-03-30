<?php
include 'db.php';
include 'header.php';

$message = "";
$status_class = "";

// 1. Fetch owners to populate the dropdown
$owners = [];
$owner_result = $conn->query("SELECT owner_id, owner_name FROM owners ORDER BY owner_name ASC");
if ($owner_result) {
    while ($row = $owner_result->fetch_assoc()) {
        $owners[] = $row;
    }
}

// 2. Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_POST['owner_id'];
    $pet_name = trim($_POST['pet_name']);
    $species = $_POST['species'];
    $age = $_POST['age'];

    if (empty($owner_id)) {
        $message = "Error: Please select an owner.";
        $status_class = "error";
    } else {
        $sql = "INSERT INTO pets (owner_id, pet_name, species, age) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issi", $owner_id, $pet_name, $species, $age);

        if ($stmt->execute()) {
            header("Location: manage_pets.php?msg=Pet registered successfully");
            exit();
        } else {
            $message = "Database Error: " . $stmt->error;
            $status_class = "error";
        }
        $stmt->close();
    }
}
?>

<div class="card"
    style="max-width: 450px; margin: 40px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
    <h2 style="text-align: center; margin-bottom: 30px;">Register New Pet</h2>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $status_class; ?>"><?php echo $message; ?></div>
        <?php
    endif; ?>

    <form action="" method="POST">
        <label>Select Owner</label>
        <select id="owner_id" name="owner_id" required
            style="width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px;">
            <option value="">-- Choose an Owner --</option>
            <?php foreach ($owners as $owner): ?>
                <option value="<?php echo $owner['owner_id']; ?>">
                    <?php echo htmlspecialchars($owner['owner_name']); ?>
                </option>
                <?php
            endforeach; ?>
        </select>

        <label>Pet Name</label>
        <input type="text" name="pet_name" placeholder="Enter pet name" required
            style="width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px;">

        <label>Species</label>
        <select name="species" required
            style="width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px;">
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Bird">Bird</option>
            <option value="Rabbit">Rabbit</option>
            <option value="Other">Other</option>
        </select>

        <label>Age</label>
        <input type="number" name="age" required
            style="width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px;">

        <button type="submit" class="btn" style="width: 100%; cursor: pointer; border: none;">Save Pet</button>
    </form>

    <div style="text-align: center; margin-top: 25px;">
        <a href="dashboard_modern.php" style="color: #888; text-decoration: none; font-size: 0.9rem;">← Back to
            Dashboard</a>
    </div>
</div>

</div>
</body>

</html>