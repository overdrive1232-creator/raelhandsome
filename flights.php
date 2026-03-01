<!DOCTYPE html>
<html>
<head>
    <title>Manage Flights</title>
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
        
        /* Active Page Highlighting */
        .flights { background-color: white !important; }
        .flights a { color: black !important; }

        /* The Main Transparent Container */
        .table-container {
            justify-self: center;
            padding: 20px 50px 50px 50px; /* Your requested padding */
            border: 4px solid white;      /* Your requested border */
            margin: 40px auto;
            background-color: rgba(0, 0, 0, 0.75); /* Transparent Black */
            width: 95%;
            max-width: 1500px;
        }

        h2 {
            color: white;
            font-size: 30px;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Table Styling */
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: transparent;
        }

        th, td {
            border: 1px solid white;
            text-align: center;
            padding: 12px;
            color: white;
            font-size: 18px;
        }

        th {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
        }

        /* Zebra Striping */
        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.1);
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.15);
            transition: 0.2s;
        }

        /* Buttons & Actions */
        .newbutton {
            background-color: #9ACD32; /* Yellowgreen */
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .edit-link { color: #9ACD32; font-size: 24px; text-decoration: none; }
        .del-link { color: #FF4500; font-size: 24px; text-decoration: none; }

    </style>
</head>
<body>

<nav class="navbar">
    <h1 class="h1title">Airline Management System</h1>
    <ul>
        <li><a href="homepage.php">Home</a></li>
        <li><a href="passengers.php">Users</a></li>
        <li><a href="airplanes.php">Airplanes</a></li>
        <li class="flights"><a href="flights.php">Flights</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
    </ul>
</nav>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Flight Schedules</h2>
        <a class="newbutton" href="newflight.php">+ Schedule New Flight</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Flight Name</th>
                <th>Airplane</th>
                <th>Departure</th>
                <th>From</th>
                <th>To</th>
                <th>Date</th>
                <th>Price</th>
                <th colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "db.php";
            $query = "SELECT * FROM flights INNER JOIN airplanes ON airplanes.airplane_id = flights.airplane_id";
            $result = mysqli_query($conn, $query);

            while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td><?= $row['flight_id'] ?></td>
                <td><?= $row['flight_name'] ?></td>
                <td><?= $row['airplane_name'] ?></td>
                <td><?= $row['departure'] ?></td>
                <td><?= $row['origin'] ?></td>
                <td><?= $row['destination'] ?></td>
                <td><?= $row['flight_date'] ?></td>
                <td>$<?= number_format($row['ticket_price'], 2) ?></td>
                <td>
                    <a class="edit-link" title="Edit" href="update3.php?flight_id=<?=$row['flight_id']?>">🖋</a>
                </td>
                <td>
                    <a class="del-link" title="Delete" href="delete3.php?flight_id=<?=$row['flight_id']?>" 
                       onclick="return confirm('Delete this flight schedule?')">🗑</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>