<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Airline Management System</title>
    <style>
        /* Global Styles */
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            color: white;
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
            padding: 8px 20px;
            border-radius: 10px;
            font-size: 22px;
            margin: 10px 0;
        }

        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .nav-links li {
            margin: 5px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border: 2px solid white;
            display: inline-block;
            transition: 0.3s;
            font-weight: bold;
        }

        .nav-links a:hover {
            background-color: white;
            color: black;
        }

        /* Active Page Style */
        .bgwhite {
            background-color: white !important;
        }
        .bgwhite a {
            color: black !important;
        }

        /* Main Responsive Container */
        .content-container {
            display: flex;
            flex-direction: row; /* Side-by-side on desktop */
            align-items: center;
            justify-content: center;
            padding: 50px 5%;
            gap: 40px;
            min-height: 80vh;
        }

        .airlineimg {
            width: 100%;
            max-width: 550px;
            border: 4px solid white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.7);
        }

        .divp2 {
            background-color: rgba(0, 0, 0, 0.8); /* 80% Transparent Black */
            padding: 40px;
            border: 4px solid white;
            border-radius: 20px;
            max-width: 600px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }

        .divp2 p {
            font-size: 22px;
            line-height: 1.6;
            text-align: center;
            margin: 0;
        }

        /* Media Query for Mobile Devices */
        @media (max-width: 900px) {
            .content-container {
                flex-direction: column; /* Stack vertically on mobile */
                text-align: center;
                padding: 20px;
            }

            .navbar {
                justify-content: center;
                text-align: center;
            }

            .divp2 p {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h1 class="h1title">Airline Management System</h1>
        <ul class="nav-links">
            <li><a href="userhomepage.php">Home</a></li>
            <li><a href="avflights.php">Available Flights</a></li>
            <li><a href="bookflights.php">Book Flights</a></li>
            <li><a href="viewflights.php">View Flights</a></li>
            <li class="bgwhite"><a href="aboutus2.php">About Us</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="content-container">
        <div class="img-wrapper">
            <img src="pilot1.avif" class="airlineimg" alt="Pilot Section">
        </div>

        <div class="divp2">
            <p>
                We are the developers of this system. We manage multiple airline platforms 
                in partnership with global aviation leaders. Our core mission is to 
                ensure a high-quality user experience, making your flight booking 
                process as easy, fast, and affordable as possible. It is our duty 
                to make your journey begin with a smile.
            </p>
        </div>
    </div>

</body>
</html>