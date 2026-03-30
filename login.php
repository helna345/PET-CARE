<?php
session_start();
include 'db.php';

// Redirect if already logged in as owner
if (isset($_SESSION['owner_id'])) {
    header("Location: book_appointment.php");
    exit();
}

$error = "";
$message = isset($_GET['msg']) ? $_GET['msg'] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Secure query for owner
    $stmt = $conn->prepare("SELECT owner_id, owner_name, password FROM owners WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Checking password (client123 is default)
        if ($password === $row['password']) {
            $_SESSION['owner_id'] = $row['owner_id'];
            $_SESSION['owner_name'] = $row['owner_name'];
            header("Location: add_pet_portal.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Account not found with that email.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care | User Login</title>
    <link rel="stylesheet" href="theme.css">
    <style>
        body {
            background: #fdfdfd;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 420px;
            text-align: center;
            border-top: 5px solid #4CAF50;
        }

        .login-container h2 {
            color: #333;
            margin-bottom: 8px;
            font-size: 1.8rem;
        }

        .login-container p {
            color: #777;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .input-group {
            text-align: left;
            margin-bottom: 22px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            background: #f9f9f9;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            border-color: #4CAF50;
            background: white;
            outline: none;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .btn-login {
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

        .btn-login:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
        }

        .error-box {
            color: #d32f2f;
            background: #ffebee;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border-left: 4px solid #d32f2f;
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
    <div class="login-container">
        <div style="font-size: 3rem; margin-bottom: 10px;">🐾</div>
        <h2>User Portal</h2>
        <p>Login to book and manage appointments.</p>

        <?php if ($message): ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border-left: 4px solid #2e7d32;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-box">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" required autofocus>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Login to Portal</button>
        </form>

        <div class="footer-links">
            <p>New to Pet Care? <a href="client_register.php">Register here</a></p>
            <p style="margin-top: 10px;">Admin? <a href="admin_login.php">Staff Login</a></p>
            <p style="margin-top: 10px;"><a href="index.php">← Back to Home</a></p>
        </div>
    </div>
</body>

</html>