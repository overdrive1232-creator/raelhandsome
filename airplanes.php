<!DOCTYPE html>
<html>
<head>
    <title>Manage Airplanes</title>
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
        
        /* Active Page Button */
        .airplanebutton { background-color: white !important; }
        .airplanebutton a { color: black !important; }

        /* The Main Transparent Container */
        .table-container {
            justify-self: center;
            padding: 20px 50px 50px 50px;
            border: 4px solid white;
            margin: 40px auto;
            background-color: rgba(0, 0, 0, 0.75);
            width: 90%;
            max-width: 1200px;
        }

        h2 {
            color: white;
            font-size: 30px;
            text-align: center;
        }

        /* Zebra Table Styling */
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
        }

        /* Zebra Striping */
        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.1);
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        /* Action Buttons */
        .newbutton {
            background-color: #9ACD32; /* YellowGreen */
            color: white;
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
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
        <li class="airplanebutton"><a href="airplanes.php">Airplanes</a></li>
        <li><a href="flights.php">Flights</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
    </ul>
</nav>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Airplane Inventory</h2>
        <a class="newbutton" href="newairplane.php">+ Add New Airplane</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Capacity</th>
                <th>Status</th>
                <th>Date Created</th>
                <th colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "db.php";
            $airplanes = mysqli_query($conn, "SELECT * FROM airplanes");
            while($row = mysqli_fetch_assoc($airplanes)){
            ?>
            <tr>
                <td><?= $row['airplane_id'] ?></td>
                <td><?= $row['airplane_name'] ?></td>
                <td><?= $row['capacity'] ?></td>
                <td><?= $row['airplane_status'] ?></td>
                <td><?= $row['datetime_created'] ?></td>
                <td>
                    <a class="edit-link" href="update2.php?airplane_id=<?=$row['airplane_id']?>">🖋</a>
                </td>
                <td>
                    <a class="del-link" href="delete2.php?airplane_id=<?=$row['airplane_id']?>" 
                       onclick="return confirm('Delete this Airplane?')">🗑</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>