<!DOCTYPE html>
<style>
    body{
        background-image: url("airline5.avif");
        background-repeat: no-repeat;
        background-size: cover;
    }
.formcontainer{
    justify-self: center;
padding-left: 50px;
padding-right: 50px;
margin-top: 20px;
border: 4px solid white;
background-color: black;
width: 300px;
}
h2 {
    color: white;
}
label{
    color: white;
}
.navbar{
justify-content: space-between;
display: flex;
background-color: black;
opacity: 80%;
}
li{
    list-style: none;
    display: inline-block;
    color: white;
    margin: 8px;
    padding: 8px;
    border: 2px solid white;
}
li:hover{
    background-color: white;
    color: black;
    cursor: pointer;
}
.submitbutton{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px white;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 100px;
    padding-right: 90px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid white;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.submitbutton:hover{
    background-color: white;
    color: black;
}
label{
    font-size: 20px;
}
input{
    font-size: 20px;
}
h2{
    font-size: 30px;
}
.h1title{
    justify-self: center;
    align-text: center;
    background-color: white;
    color: black;
    padding: 8px;
    border-radius: 10px;
    margin-left: 600px;
}
.loginnote{
    color: white;
}
.login{
    background-color: white;
    color: black;
    border-radius: 4px;
    box-shadow: 2px 2px 3px 4px white;
    font-size: 20px;
    width: 46px;
    cursor: pointer;
    padding: 5px;
}
a{
    text-decoration: none;
    color: black;
}
.forms{
display: flex;
}
a{
    text-decoration: none;
    color: white;
}
.a4{
    color: black;
}
</style>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Airline Management System</h1>
    <li><a href="homepage.php">Home</a></li>
    <li class="userbutton"><a class="a2" href="passengers.php">Users</a></li>
    <li><a href="airplanes.php">Airplanes</a></li>
    <li><a href="flights.php">Flights</a></li>
    <li><a href="aboutus.php">About Us</a></li>
    <li><a href="contactus.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
<h2>Edit Airplane</h2>

<?php
include "db.php";
$flight_id = $_GET['flight_id'];

if(isset($_POST['submit7'])) {
$flight_name2 = $_POST['flight_name2'];
$airplane_id2 = $_POST['airplane_id2'];
$departure2 = $_POST['departure2'];
$from2 = $_POST['from2'];
$to2 = $_POST['to2'];
$flight_date2 = $_POST['flight_date2'];
$ticket_price2 = $_POST['ticket_price2'];

mysqli_query($conn, "UPDATE flights SET flight_name='$flight_name2', airplane_id='$airplane_id2', 
departure='$departure2', origin='$from2', destination='$to2', 
flight_date='$flight_date2', ticket_price='$ticket_price2' WHERE flight_id = '$flight_id'");
header("Location: flights.php");
}
$result3 = mysqli_query($conn, "SELECT * FROM flights WHERE flight_id='$flight_id'");
$flights = mysqli_fetch_assoc($result3);
?>
<form method="POST" class="forms">
    <div class="divform">
    <label>Flight Name</label><br>
    <input type="text" name="flight_name2" placeholder="Flight Name" required><br><br>

    <label>Airplane ID</label><br>
    <input type="text" name="airplane_id2" placeholder="Airplane ID" required><br><br>

    <label>Departure</label><br>
    <input type="text" name="departure2" placeholder="Departure" required><br><br>

    <label>From</label><br>
    <input type="text" name="from2" placeholder="From" required><br><br>

    <label>To</label><br>
    <input type="text" name="to2" placeholder="To" required><br><br>

    <label>Flight Date</label><br>
    <input type="text" name="flight_date2" placeholder="Flight Date" required><br><br>

    <label>Ticket Price</label><br>
    <input type="text" name="ticket_price2" placeholder="Ticket price" required><br><br>

    <button name="submit7" class="submitbutton">Update</button>
    <p class="loginnote">Do you have an another account?</p><p class="login">
        <a href="dashboard.php" class="a4">Login</a></p>
        </div>
</form>
</div>
</body>
</html>