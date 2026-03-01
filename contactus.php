<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <style>
        /* Global Background */
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
            background-attachment: fixed;
        }

        /* Fixed Top Navbar */
        .navbar {
            display: flex;
            justify-content: space-between; /* Pushes title to left, menu to right */
            align-items: center;
            background-color: rgba(0, 0, 0, 0.85); /* Transparent black */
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
            margin: 0;
            padding: 0;
            display: flex; /* Sits <li> items side-by-side */
            list-style: none;
        }

        .nav-links li {
            margin-left: 10px;
            padding: 8px 15px;
            border: 2px solid white;
            transition: 0.3s;
        }

        .nav-links li a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .nav-links li:hover {
            background-color: white;
            cursor: pointer;
        }

        .nav-links li:hover a {
            color: black;
        }

        /* Active Page Style */
        .contactus {
            background-color: white !important;
        }
        .contactus a {
            color: black !important;
        }

        /* Contact Content Container */
        .divcontact {
            background-color: rgba(0, 0, 0, 0.75); /* Matching your other pages */
            width: 80%;
            max-width: 800px;
            margin: 50px auto; /* Centers the box */
            padding: 50px;
            border: 4px solid white; /* Your requested border style */
            border-radius: 20px;
            text-align: center;
        }

        .divh1 {
            color: white;
            font-size: 40px;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .contact-box {
            color: white;
            font-size: 28px;
            border: 1px solid white;
            padding: 15px;
            margin: 15px auto;
            width: fit-content;
            min-width: 400px;
            background-color: rgba(255, 255, 255, 0.1);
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
            <li><a href="aboutus.php">About Us</a></li>
            <li class="contactus"><a href="contactus.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="divcontact">
        <h1 class="divh1">Communicate with us</h1>
        <div class="contact-box">📞 Contact No. +189183748586</div>
        <div class="contact-box">☎️ Tel No. 722-1623</div>
    </div>

</body>
</html>