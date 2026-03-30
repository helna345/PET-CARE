<?php
// index.php - Modern Front Landing Page
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care | Landing Page</title>
    <style>
        /* Modern Design System */
        :root {
            --primary-color: #4CAF50;
            --primary-hover: #45a049;
            --light-gray: #f4f4f4;
            --white: #ffffff;
            --dark-text: #333333;
            --muted-text: #666666;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--light-gray);
            color: var(--dark-text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Header */
        header {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 1.2rem 5%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
        }

        .system-title {
            font-size: 1.6rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Hero Container */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 5%;
            flex: 1;
            gap: 40px;
        }

        /* Text Section (Left) */
        .hero-text {
            flex: 1;
            max-width: 550px;
        }

        .hero-text h1 {
            font-size: 3.2rem;
            line-height: 1.2;
            margin-bottom: 25px;
            color: var(--dark-text);
        }

        .hero-text p {
            font-size: 1.3rem;
            color: var(--muted-text);
            margin-bottom: 40px;
        }

        /* Get Started Button */
        .btn-get-started {
            display: inline-block;
            background-color: var(--primary-color);
            color: var(--white);
            padding: 18px 45px;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }

        .btn-get-started:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }

        /* Image Section (Right) */
        .hero-image {
            flex: 1;
            display: flex;
            justify-content: flex-end;
        }

        .hero-image img {
            width: 100%;
            max-width: 550px;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            transition: transform 0.5s ease;
        }

        .hero-image img:hover {
            transform: scale(1.02);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 60px 5%;
            }

            .hero-text {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .hero-text h1 {
                font-size: 2.5rem;
            }

            .hero-image {
                justify-content: center;
                margin-top: 30px;
            }
        }

        @media (max-width: 600px) {
            .hero-text h1 {
                font-size: 2rem;
            }

            .btn-get-started {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="header-content">
            <div class="system-title">🐾 Pet Care</div>
        </div>
    </header>

    <main class="hero">
        <div class="hero-text">
            <h1>Professional Care for Your Pets</h1>
            <p>A comprehensive system for vaccination tracking, appointment scheduling, and health records.</p>
            <div style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px; align-items: flex-start;">
                <a href="login.php" class="btn-get-started" style="padding: 15px 40px; font-size: 1.2rem;">User Login /
                    Portal</a>
                <a href="admin_login.php"
                    style="color: #666; text-decoration: none; font-size: 0.9rem; margin-left: 10px;">Staff / Admin
                    Login →</a>
            </div>
        </div>

        <div class="hero-image">
            <img src="pet_care_hero_v2.png" alt="Happy Clinic Pets">
        </div>
    </main>

</body>

</html>