<<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - AirlineMS</title>
    <style>
        /* Global Background */
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background-attachment: fixed;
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
        .userbutton {
            background-color: white !important;
        }
        .userbutton a {
            color: black !important;
        }

        /* The Main Transparent Container */
        .table-container {
            justify-self: center;
            padding: 20px 50px 50px 50px;
            border: 4px solid white;
            margin: 40px auto;
            background-color: rgba(0, 0, 0, 0.75);
            width: 90%;
            max-width: 1300px;
        }

        h2 {
            color: white;
            font-size: 30px;
            text-align: center;
            margin-bottom: 20px;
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
            text-transform: uppercase;
        }

        /* Zebra Striping */
        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.1);
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        /* Action Icons */
        .edit-link {
            color: #9ACD32; /* YellowGreen */
            font-size: 24px;
            text-decoration: none;
        }

        .del-link {
            color: #FF4500; /* Red-Orange */
            font-size: 24px;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h1 class="h1title">Airline Management System</h1>
        <ul class="nav-links">
            <li><a href="homepage.php">Home</a></li>
            <li class="userbutton"><a href="passengers.php">Users</a></li>
            <li><a href="airplanes.php">Airplanes</a></li>
            <li><a href="flights.php">Flights</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="table-container">
        <h2>Registered Users & Passengers</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Address</th>
                    <th>Role</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "db.php";
                $passengers = mysqli_query($conn, "SELECT * FROM users");
                while($row = mysqli_fetch_assoc($passengers)){
                ?>
                <tr>
                    <td><?= $row['user_id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['age'] ?></td>
                    <td><?= $row['sex'] ?></td>
                    <td><?= $row['address'] ?></td>
                    <td><?= ucfirst($row['user_type']) ?></td>
                    <td>
                        <a class="edit-link" title="Edit User" href="update.php?user_id=<?=$row['user_id']?>">🖋</a>
                    </td>
                    <td>
                        <a class="del-link" title="Delete User" href="delete.php?user_id=<?=$row['user_id']?>" 
                           onclick="return confirm('Delete this user?')">🗑</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>