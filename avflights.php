<!DOCTYPE html>
<html>
<head>
    <title>Available Flights</title>
    <style>
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
            background-attachment: fixed; /* Keeps background still while scrolling */
        }

        /* Navbar Styling */
        .navbar {
            justify-content: space-between;
            display: flex;
            background-color: black;
            opacity: 0.8;
            padding: 10px;
        }

        .h1title {
            background-color: white;
            color: black;
            padding: 8px 20px;
            border-radius: 10px;
            font-size: 24px;
            margin: 0;
        }

        ul { margin: 0; padding: 0; }

        li {
            list-style: none;
            display: inline-block;
            margin: 0 5px;
            padding: 8px;
            border: 2px solid white;
        }

        li a { text-decoration: none; color: white; }
        .flights { background-color: white; }
        .flights a { color: black !important; }

        /* The "Form Container" Style with Transparency */
        .table-container {
            justify-self: center;
            padding: 20px 50px 50px 50px; /* Top Right Bottom Left */
            border: 4px solid white;
            margin: 20px auto;
            background-color: rgba(0, 0, 0, 0.75); /* Black with 75% transparency */
            width: 90%;
            max-width: 1400px;
        }

        h2 {
            color: white;
            font-size: 30px;
            text-align: center;
        }

        /* The New Zebra Table within the Black Container */
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: transparent; /* Let container background show */
        }

        th, td {
            border: 1px solid white; /* White borders to match your theme */
            text-align: left;
            padding: 12px;
            color: white; /* Text must be white to see on black */
            font-size: 18px;
        }

        th {
            background-color: rgba(255, 255, 255, 0.2); /* Semi-transparent white for header */
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Zebra Striping for the dark theme */
        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.1); /* Very faint white stripes */
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.2); /* Highlight on hover */
        }
    </style>
</head>
<body>

<nav class="navbar">
    <h1 class="h1title">Airline Management System</h1>
    <ul>
        <li><a href="userhomepage.php">Home</a></li>
        <li class="flights"><a href="avflights.php">Available Flights</a></li>
        <li><a href="bookflights.php">Book Flights</a></li>
        <li><a href="viewflights.php">View Flights</a></li>
        <li><a href="aboutus2.php">About Us</a></li>
        <li><a href="contactus2.php">Contact Us</a></li>
    </ul>
</nav>

<div class="table-container">
    <h2>Available Flights</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Airplane</th>
                <th>Departure</th>
                <th>From</th>
                <th>To</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "db.php";
            $query = "SELECT * FROM flights 
                      INNER JOIN airplanes ON airplanes.airplane_id = flights.airplane_id";
            $airplanes = mysqli_query($conn, $query);

            while($row = mysqli_fetch_assoc($airplanes)){
            ?>
            <tr>
                <td><?= $row['flight_id'] ?></td>
                <td><?= $row['flight_name'] ?></td>
                <td><?= $row['airplane_name'] ?></td>
                <td><?= $row['departure'] ?></td>
                <td><?= $row['origin'] ?></td>
                <td><?= $row['destination'] ?></td>
                <td><?= $row['flight_date'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>