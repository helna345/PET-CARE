<?php
include 'db.php';

$message = "";

// Fetch owners for the dropdown (optional but helpful, user asked for "Owner ID (number)")
// However, the prompt specifically asks for "Owner ID (number, required)" as a form field.
// I will stick to the literal request but add a success/error check.

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_POST['owner_id'];
    $pet_name = $_POST['pet_name'];
    $species = $_POST['type']; // "Type" maps to "species" in schema
    $breed = $_POST['breed'];
    $age = $_POST['age'];

    $sql = "INSERT INTO pets (owner_id, pet_name, species, breed, age) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $owner_id, $pet_name, $species, $breed, $age);

    if ($stmt->execute()) {
        $message = "Pet added successfully!";
    }
    else {
        $message = "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Pet</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin: 10px 0 5px;
            color: #34495e;
            font-weight: bold;
        }
        input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        input:focus {
            outline-color: #2196F3;
        }
        .btn {
            background-color: #2196F3;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1.1rem;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn:hover {
            background-color: #1976D2;
        }
        .message {
            padding: 10px;
            border-radius: 4px;
            text-align: center;
            margin-bottom: 15px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Pet</h2>
        
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php
endif; ?>

        <form action="add_pet.php" method="POST">
            <label for="owner_id">Owner ID</label>
            <input type="number" id="owner_id" name="owner_id" required>

            <label for="pet_name">Pet Name</label>
            <input type="text" id="pet_name" name="pet_name" required>

            <label for="type">Type (e.g., Dog, Cat)</label>
            <input type="text" id="type" name="type">

            <label for="breed">Breed</label>
            <input type="text" id="breed" name="breed">

            <label for="age">Age</label>
            <input type="number" id="age" name="age">

            <button type="submit" class="btn">Save Pet</button>
        </form>
    </div>
</body>
</html>
