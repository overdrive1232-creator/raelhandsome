<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Flights - AirlineMS</title>
    <style>
        /* Global Background */
        body {
            background-image: url("airline5.avif");
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            color: white;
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

        .nav-links a:hover { background-color: white; color: black; }

        /* Active Page Style */
        .a3 { background-color: white !important; color: black !important; }

        /* Form Styling */
        .formcontainer {
            background-color: rgba(0, 0, 0, 0.85);
            width: 90%;
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border: 4px solid white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h2 { text-align: center; margin-top: 0; font-size: 32px; }

        .id-badge {
            background-color: white;
            color: black;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        label { display: block; margin-bottom: 5px; font-weight: bold; }

        input[type="text"], input[type="number"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid white;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 5px;
            box-sizing: border-box; /* Ensures padding doesn't affect width */
        }

        /* Flex row for card details */
        .card-details {
            display: flex;
            gap: 10px;
        }

        .card-details div { flex: 1; }

        .submit-btn {
            width: 100%;
            background-color: transparent;
            color: white;
            border: 2px solid white;
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .submit-btn:hover { background-color: white; color: black; }

        /* Responsiveness */
        @media (max-width: 600px) {
            .navbar { justify-content: center; }
            .card-details { flex-direction: column; }
        }
    </style>
</head>
<body>

<?php
    session_start();
    // Use a fallback if session isn't set to avoid errors
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "Not Logged In";
?>

    <nav class="navbar">
        <h1 class="h1title">Airline Management System</h1>
        <ul class="nav-links">
            <li><a href="userhomepage.php">Home</a></li>
            <li><a href="avflights.php">Available Flights</a></li>
            <li><a href="bookflights.php" class="a3">Book Flights</a></li>
            <li><a href="viewflights.php">View Flights</a></li>
            <li><a href="aboutus2.php">About Us</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="formcontainer">
        <form method="POST" action="buytickets.php">
            <h2>Buy a Ticket</h2>
            
            <div class="id-badge">Logged in as User ID: <?= $user_id ?></div>

            <label>Confirm User ID</label>
            <input type="text" name="user_id5" placeholder="Enter your ID" required>

            <label>Flight ID</label>
            <input type="text" name="foreignfid" placeholder="e.g. 101" required>

            <label>Debit/Credit Card Number</label>
            <input type="text" name="card_number" placeholder="0000 0000 0000 0000" required>

            <div class="card-details">
                <div>
                    <label>PIN</label>
                    <input type="password" name="card_pin" maxlength="4" required>
                </div>
                <div>
                    <label>Quantity</label>
                    <input type="number" name="ticket_quantity" min="1" value="1" required>
                </div>
            </div>

            <div class="card-details">
                <div>
                    <label>Exp. Month</label>
                    <input type="text" name="exp_month" placeholder="MM" required>
                </div>
                <div>
                    <label>Exp. Year</label>
                    <input type="text" name="exp_year" placeholder="YYYY" required>
                </div>
                <div>
                    <label>CVC</label>
                    <input type="text" name="cvc" placeholder="123" required>
                </div>
            </div>

            <input type="submit" name="submit8" value="CONFIRM PURCHASE" class="submit-btn">
        </form>
    </div>

</body>
</html>