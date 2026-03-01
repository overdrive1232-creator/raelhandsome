<!DOCTYPE html>
<html>
<head>
    <title>Ticket History</title>
    <style>
        /* Global Styles */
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
            margin-left: 20px;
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
        
        /* Highlighting the active page */
        .active-page { background-color: white; }
        .active-page a { color: black !important; }

        /* The "Form Container" Style with Transparency */
        .table-container {
            justify-self: center;
            padding: 20px 50px 50px 50px; /* Exact padding from your request */
            border: 4px solid white;      /* Exact border from your request */
            margin: 40px auto;
            background-color: rgba(0, 0, 0, 0.75); /* Black with 75% transparency */
            width: 80%;
            max-width: 1200px;
        }

        h2 {
            color: white;
            font-size: 30px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* The Zebra Table */
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: transparent;
        }

        th, td {
            border: 1px solid white;
            text-align: center;
            padding: 15px;
            color: white;
            font-size: 20px;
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
            background-color: rgba(255, 255, 255, 0.2);
            transition: 0.3s;
        }
    </style>
</head>
<body>

<?php
    session_start();
    // Fetching the user ID from the session
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
?>

<nav class="navbar">
    <h1 class="h1title">Airline Management System</h1>
    <ul>
        <li><a href="userhomepage.php">Home</a></li>
        <li><a href="avflights.php">Available Flights</a></li>
        <li><a href="bookflights.php">Book Flights</a></li>
        <li class="active-page"><a href="viewflights.php">View Flights</a></li>
        <li><a href="aboutus2.php">About Us</a></li>
        <li><a href="contactus2.php">Contact Us</a></li>
    </ul>
</nav>

<div class="table-container">
    <h2>My Ticket History</h2>
    <table>
        <thead>
            <tr>
                <th>Ticket No.</th>
                <th>Flight Name</th>
                <th>No. of Tickets</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "db.php";
            // Query to get user specific tickets
            $query = "SELECT * FROM tickets 
                      INNER JOIN flights ON flights.flight_id = tickets.flight_id 
                      WHERE user_id = $user_id";
            $tickets = mysqli_query($conn, $query);

            if(mysqli_num_rows($tickets) > 0) {
                while($row = mysqli_fetch_assoc($tickets)) {
                    echo "<tr>
                            <td>{$row['ticket_id']}</td>
                            <td>{$row['flight_name']}</td>
                            <td>{$row['ticket_quantity']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3' style='padding: 30px;'>No booking history found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>