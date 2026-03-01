<?php
session_start();

// 1. Fixed the Session Check: headers must come before any HTML
if(!isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AirlineMS - Home</title>
    <style>
        /* Base Styles */
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            color: white;
            overflow-x: hidden;
        }

        /* Responsive Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.9);
            padding: 10px 5%;
            border-bottom: 2px solid white;
            flex-wrap: wrap;
        }

        .h1title {
            background-color: white;
            color: black;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: clamp(16px, 4vw, 22px);
            margin: 10px 0;
        }

        .nav-links {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border: 2px solid white;
            font-weight: bold;
            transition: 0.3s;
            font-size: 14px;
        }

        .nav-links a:hover {
            background-color: white;
            color: black;
        }

        /* Welcome Header */
        .welcome-user {
            background-color: white;
            color: black;
            width: fit-content;
            padding: 5px 20px;
            border-radius: 5px;
            margin: 20px auto;
            font-weight: bold;
        }

        /* Main Content Grid */
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 40px;
            padding: 20px 5%;
        }

        /* Automatic Image Slider */
        .slider-wrapper {
            flex: 1;
            min-width: 300px;
            max-width: 600px;
            border: 4px solid white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
        }

        .slides {
            display: flex;
            width: 500%; /* 5 images */
            animation: slide-auto 20s infinite;
        }

        .slides img {
            width: 20%;
            height: 400px;
            object-fit: cover;
        }

        @keyframes slide-auto {
            0% { transform: translateX(0); }
            20% { transform: translateX(0); }
            25% { transform: translateX(-20%); }
            45% { transform: translateX(-20%); }
            50% { transform: translateX(-40%); }
            70% { transform: translateX(-40%); }
            75% { transform: translateX(-60%); }
            95% { transform: translateX(-60%); }
            100% { transform: translateX(0); }
        }

        /* Welcome Text Card */
        .welcome-card {
            flex: 1;
            min-width: 300px;
            max-width: 550px;
            background-color: rgba(0, 0, 0, 0.8);
            padding: 40px;
            border-radius: 20px;
            border: 4px solid white;
            text-align: center;
        }

        .welcome-card h1 { font-size: clamp(24px, 5vw, 45px); margin: 0; }
        .highlight { background-color: white; color: black; padding: 0 10px; border-radius: 5px; }
        
        .p1 {
            font-size: 18px;
            line-height: 1.6;
            margin: 25px 0;
            border-top: 2px solid white;
            padding-top: 20px;
        }

        .logout-btn {
            background-color: white;
            color: black;
            padding: 10px 30px;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
        }

        .logout-btn:hover {
            background-color: #d9534f;
            color: white;
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .navbar { justify-content: center; }
            .container { flex-direction: column; }
            .welcome-card { padding: 20px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h1 class="h1title">Airline Management System</h1>
        <ul class="nav-links">
            <li><a href="homepage.php" style="background: white; color: black;">Home</a></li>
            <li><a href="avflights.php">Available Flights</a></li>
            <li><a href="bookflights.php">Book Flights</a></li>
            <li><a href="viewflights.php">View Flights</a></li>
            <li><a href="aboutus2.php">About Us</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="welcome-user">
        Welcome, <?= htmlspecialchars($_SESSION['name']); ?>
    </div>

    <main class="container">
        <div class="slider-wrapper">
            <div class="slides">
                <img src="airline1.avif" alt="Slide 1">
                <img src="airline3.avif" alt="Slide 2">
                <img src="airline4.avif" alt="Slide 3">
                <img src="pilot1.avif" alt="Slide 4">
                <img src="airline5.avif" alt="Slide 5">
            </div>
        </div>

        <div class="welcome-card">
            <h1>Welcome to <span class="highlight">AirlineMS</span></h1>
            <p class="p1">
                Experience the fastest flights available around the world. 
                Our system ensures a quick, easy, and affordable booking experience. 
                Thank you for choosing us for your global travels.
            </p>
            <a href="logout.php" class="logout-btn">LOG OUT</a>
        </div>
    </main>

</body>
</html>