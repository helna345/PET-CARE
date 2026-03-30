<?php
session_start();
include 'db.php';

// Redirect if already logged in
if (isset($_SESSION['owner_id'])) {
    header("Location: book_appointment.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['owner_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    // Server-side password length validation
    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        // Check if email already exists
    $check_stmt = $conn->prepare("SELECT owner_id FROM owners WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        $error = "An account with this email already exists.";
    } else {
        // Insert new owner
        $stmt = $conn->prepare("INSERT INTO owners (owner_name, phone, email, address, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $phone, $email, $address, $password);

        if ($stmt->execute()) {
            header("Location: login.php?msg=" . urlencode("Registration successful! Please login to continue."));
            exit();
        } else {
            $error = "Error during registration. Please try again.";
        }
        $stmt->close();
    }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care | User Registration</title>
    <link rel="stylesheet" href="theme.css">
    <style>
        body {
            background: #fdfdfd;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .register-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 500px;
            text-align: center;
            border-top: 5px solid #4CAF50;
        }

        .register-container h2 {
            color: #333;
            margin-bottom: 8px;
            font-size: 1.8rem;
        }

        .register-container p {
            color: #777;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .input-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #555;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .input-group input,
        .input-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            background: #f9f9f9;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .msg-box {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .error-box {
            color: #d32f2f;
            background: #ffebee;
            border-left: 4px solid #d32f2f;
        }

        .success-box {
            color: #2e7d32;
            background: #e8f5e9;
            border-left: 4px solid #2e7d32;
        }

        .footer-links {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 0.85rem;
            color: #999;
        }

        .footer-links a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div style="font-size: 3rem; margin-bottom: 10px;">🐕</div>
        <h2>User Portal</h2>
        <p>Create your account to book appointments.</p>

        <?php if ($error): ?>
            <div class="msg-box error-box">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="msg-box success-box">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="owner_name" placeholder="John Doe" required>
            </div>
            <div class="input-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" placeholder="9876543210" required pattern="[0-9]{10}" maxlength="10"
                    title="Please enter a valid 10-digit phone number">
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" required>
            </div>
            <div class="input-group">
                <label>Address</label>
                <textarea name="address" placeholder="123 Main St, City" rows="2"></textarea>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Min 8 characters" required minlength="8">
            </div>
            <button type="submit" class="btn-register">Register Account</button>
        </form>

        <div class="footer-links">
            <p>Already have an account? <a href="login.php">Login Here</a></p>
            <p style="margin-top: 10px;"><a href="index.php">← Back to Home</a></p>
        </div>
    </div>
</body>

</html>