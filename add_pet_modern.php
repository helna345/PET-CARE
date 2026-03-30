<?php
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_POST['owner_id'];
    $pet_name = $_POST['pet_name'];
    $species = $_POST['type']; // Mapping "Type" to "species" in DB
    $breed = $_POST['breed'];
    $age = $_POST['age'];

    // Secure insertion with prepared statements
    $sql = "INSERT INTO pets (owner_id, pet_name, species, breed, age) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $owner_id, $pet_name, $species, $breed, $age);

    if ($stmt->execute()) {
        header("Location: dashboard_modern.php?status=success");
        exit();
    }
    else {
        $error = "Execution failed: " . $stmt->error;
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
    <title>Add New Pet</title>
    <style>
        /* Base Reset & Background */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Card Container */
        .card {
            background-color: #fff;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        h2 {
            text-align: center;
            color: #333;
            font-size: 24px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        /* Form Controls */
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        input:focus {
            outline: none;
            border-color: #4CAF50;
            background-color: #fff;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.1);
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #45a049;
        }

        /* Error Message */
        .error-message {
            background-color: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            border: 1px solid #ffcdd2;
        }

        /* Back Link */
        .back-link {
            text-align: center;
            margin-top: 25px;
        }

        .back-link a {
            color: #888;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .back-link a:hover {
            color: #333;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Add New Pet</h2>

        <?php if ($error): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php
endif; ?>

        <form action="" method="POST">
            <label for="owner_id">Owner ID</label>
            <input type="number" id="owner_id" name="owner_id" placeholder="Enter Owner ID" required>

            <label for="pet_name">Pet Name</label>
            <input type="text" id="pet_name" name="pet_name" placeholder="Enter pet name" required>

            <label for="type">Type</label>
            <input type="text" id="type" name="type" placeholder="e.g. Dog, Cat">

            <label for="breed">Breed</label>
            <input type="text" id="breed" name="breed" placeholder="e.g. Bulldog">

            <label for="age">Age</label>
            <input type="number" id="age" name="age" placeholder="Enter age">

            <button type="submit" class="btn-submit">Save Pet</button>
        </form>

        <div class="back-link">
            <a href="dashboard_modern.php">← Back to Dashboard</a>
        </div>
    </div>

</body>
</html>
