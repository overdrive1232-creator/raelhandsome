<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - AirlineMS</title>
    <style>
        /* Global Background */
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background-attachment: fixed;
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

        /* Active Page Style */
        .aboutus {
            background-color: white !important;
        }
        .aboutus a {
            color: black !important;
        }

        /* Main Content Layout */
        .content-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px;
            gap: 40px;
            flex-wrap: wrap; /* Stacks on mobile */
        }

        .airlineimg {
            width: 500px;
            max-width: 90%;
            border-radius: 15px;
            border: 4px solid white;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.8);
        }

        .divp2 {
            background-color: rgba(0, 0, 0, 0.8);
            max-width: 600px;
            padding: 40px;
            border: 4px solid white;
            border-radius: 20px;
            box-shadow: 0px 10px 20px rgba(0,0,0,0.5);
        }

        .divp2 p {
            color: white;
            font-size: 24px;
            line-height: 1.6;
            text-align: center;
            margin: 0;
        }

        h2 {
            color: white;
            text-align: center;
            font-size: 40px;
            text-transform: uppercase;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h1 class="h1title">Airline Management System</h1>
        <ul class="nav-links">
            <li><a href="homepage.php">Home</a></li>
            <li><a href="passengers.php">Users</a></li>
            <li><a href="airplanes.php">Airplanes</a></li>
            <li><a href="flights.php">Flights</a></li>
            <li class="aboutus"><a href="aboutus.php">About Us</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
        </ul>
    </nav>

    <h2>Who We Are</h2>

    <div class="content-wrapper">
        <img src="pilot1.avif" class="airlineimg" alt="Our Pilot">

        <div class="divp2">
            <p>
                We are the developers of this system, specializing in high-performance 
                aviation management solutions. In partnership with industry leaders, 
                this system ensures that passengers enjoy a seamless, world-class 
                experience. It is our duty to prioritize your comfort and simplify 
                the flight booking process through cutting-edge technology.
            </p>
        </div>
    </div>

</body>
</html>