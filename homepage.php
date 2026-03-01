 <?php
    session_start();
    // Safety check: Redirect if not logged in
    if(!isset($_SESSION['user_id'])){
        header("Location: dashboard.php");
        exit();
    }
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - AirlineMS</title>
    <style>
        /* Global Styles */
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* Fixed Top Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.9);
            padding: 10px 30px;
            border-bottom: 2px solid white;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .h1title {
            background-color: white;
            color: black;
            padding: 8px 20px;
            border-radius: 10px;
            font-size: 22px;
            margin: 0;
        }

        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            margin-left: 10px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border: 2px solid white;
            transition: 0.3s;
            font-weight: bold;
            display: inline-block;
        }

        .nav-links a:hover {
            background-color: white;
            color: black;
        }

        /* Main Content Grid */
        .main-container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 50px;
            flex-wrap: wrap;
        }

        /* Left Side: Slider */
        .slider-section {
            flex: 1;
            max-width: 600px;
            min-width: 300px;
        }

        .slides {
            display: flex;
            overflow: hidden;
            width: 100%;
            height: 400px;
            border: 4px solid white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .img2 {
            width: 100%;
            height: 100%;
            object-fit: cover;
            flex-shrink: 0;
            animation: slide-animation 20s infinite;
        }

        @keyframes slide-animation {
            0% { transform: translateX(0); }
            20% { transform: translateX(0); }
            25% { transform: translateX(-100%); }
            45% { transform: translateX(-100%); }
            50% { transform: translateX(-200%); }
            70% { transform: translateX(-200%); }
            75% { transform: translateX(-300%); }
            95% { transform: translateX(-300%); }
            100% { transform: translateX(0); }
        }

        /* Right Side: Welcome Text */
        .welcome-section {
            flex: 1;
            max-width: 600px;
            background-color: rgba(0, 0, 0, 0.75);
            padding: 40px;
            border: 4px solid white;
            border-radius: 20px;
            color: white;
            text-align: center;
            margin: 20px;
        }

        .h1 { font-size: 45px; margin: 0; }
        .h12 { background-color: white; color: black; padding: 0 10px; border-radius: 5px; }
        
        .welcome-user {
            background-color: white;
            color: black;
            display: inline-block;
            padding: 5px 20px;
            border-radius: 50px;
            font-weight: bold;
            margin: 20px 0;
        }

        .p1 {
            font-size: 18px;
            line-height: 1.6;
            border-top: 1px solid rgba(255,255,255,0.3);
            padding-top: 20px;
        }

        .logout {
            background-color: #ff4d4d;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 30px;
            transition: 0.3s;
            border: 2px solid white;
        }

        .logout:hover {
            background-color: white;
            color: black;
        }
    </style>
</head>
<body>


    <nav class="navbar">
        <h1 class="h1title">Airline Management System</h1>
        <ul class="nav-links">
            <li><a href="homepage.php" style="background: white; color: black;">Home</a></li>
            <li><a href="passengers.php">Users</a></li>
            <li><a href="airplanes.php">Airplanes</a></li>
            <li><a href="flights.php">Flights</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="main-container">
        <div class="slider-section">
            <div class="slides">
                <img src="airline1.avif" class="img2">
                <img src="airline3.avif" class="img2">
                <img src="airline4.avif" class="img2">
                <img src="pilot1.avif" class="img2">
            </div>
            <p style="color: white; text-align: center; margin-top: 10px;"><i>Our Premium Fleet & Staff</i></p>
        </div>

        <div class="welcome-section">
            <h1 class="h1">Welcome to <span class="h12">AirlineMS</span></h1>
            <div class="welcome-user">Admin: <?= $_SESSION['name']; ?></div>
            
            <p class="p1">
                You are currently logged into the Manager Dashboard. From here, you can oversee passenger records, 
                manage aircraft inventory, and schedule upcoming flights. Our system ensures a seamless, 
                high-speed experience for destinations worldwide.
            </p>

            <a class="logout" href="logout.php">LOG OUT</a>
        </div>
    </div>

</body>
</html>