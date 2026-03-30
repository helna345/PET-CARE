<?php
include 'client_header.php';
include 'db.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pet_name = trim($_POST['pet_name']);
    $species = $_POST['species'];
    $owner_id = $_SESSION['owner_id'];

    if (!empty($pet_name)) {
        // Redirection to booking with pet name and species
        header("Location: book_appointment.php?new_pet=" . urlencode($pet_name) . "&species=" . urlencode($species));
        exit();
    } else {
        $message = "Please enter your pet's name.";
    }
}
?>

<div class="login-container"
    style="max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;">
    <div style="font-size: 3.5rem; margin-bottom: 20px;">🐶</div>
    <h2 style="color: #333; margin-bottom: 10px;">User Portal</h2>
    <p style="color: #666; margin-bottom: 30px;">To get started, please tell us your pet's name.</p>

    <?php if ($message): ?>
        <div
            style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="input-group" style="text-align: left; margin-bottom: 25px;">
            <label
                style="display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 0.85rem; text-transform: uppercase;">Pet's
                Name</label>
            <input type="text" name="pet_name" placeholder="e.g. Buddy, Max, Luna" required autofocus
                style="width: 100%; padding: 15px; border: 1.5px solid #e0e0e0; border-radius: 12px; font-size: 1.1rem; background: #fdfdfd;">
        </div>

        <div class="input-group" style="text-align: left; margin-bottom: 25px;">
            <label
                style="display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 0.85rem; text-transform: uppercase;">Species</label>
            <select name="species" required
                style="width: 100%; padding: 15px; border: 1.5px solid #e0e0e0; border-radius: 12px; font-size: 1.1rem; background: #fdfdfd; cursor: pointer; appearance: none;">
                <option value="Dog">Dog</option>
                <option value="Cat">Cat</option>
                <option value="Bird">Bird</option>
                <option value="Rabbit">Rabbit</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <button type="submit" class="btn-login"
            style="width: 100%; padding: 16px; background: #4CAF50; color: white; border: none; border-radius: 12px; font-size: 1.1rem; font-weight: 700; cursor: pointer; transition: all 0.3s;">
            Continue to Booking →
        </button>
    </form>

    <div style="margin-top: 25px; font-size: 0.9rem; color: #888;">
        <p>Already have pets? They will be suggested in the next step.</p>
    </div>
</div><!-- container end -->
</body>

</html>