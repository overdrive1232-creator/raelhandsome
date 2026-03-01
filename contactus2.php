<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Airline Management System</title>
    <style>
        /* Global Background */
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

        /* Contact Container */
        .divcontact {
            background-color: rgba(0, 0, 0, 0.8);
            width: 90%;
            max-width: 800px;
            margin: 60px auto;
            padding: 40px;
            border: 4px solid white;
            border-radius: 20px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.5);
            text-align: center;
        }

        .divh1 {
            color: white;
            font-size: 40px;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Responsive Contact Boxes */
        .contact-item {
            color: white;
            font-size: clamp(18px, 4vw, 30px); /* Responsive font size */
            text-align: center;
            border: 2px solid white;
            padding: 15px;
            margin: 15px auto;
            width: 80%;
            max-width: 600px;
            background-color: rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }

        .contact-item:hover {
            background-color: white;
            color: black;
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .navbar {
                justify-content: center;
            }
            .divh1 {
                font-size: 30px;
            }
            .divcontact {
                padding: 20px;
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
            <li><a href="aboutus2.php">About Us</a></li>
            <li class="bgwhite"><a href="contactus2.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="divcontact">
        <h1 class="divh1">Communicate with us</h1>
        <div class="contact-item">📞 Contact No. +189183748586</div>
        <div class="contact-item">☎️ Tel No. 722-1623</div>
    </div>

</body>
</html>