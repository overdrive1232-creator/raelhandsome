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
margin-top: 80px;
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
$airplane_id = $_GET['airplane_id'];

if(isset($_POST['submit4'])) {
$airplane_name = $_POST['airplane_name'];
$capacity = $_POST['capacity'];
$airplane_status = $_POST['airplane_status'];

mysqli_query($conn, "UPDATE airplanes SET airplane_name='$airplane_name', capacity='$capacity', 
airplane_status='$airplane_status' WHERE airplane_id = '$airplane_id'");
header("Location: airplanes.php");
}
$result2 = mysqli_query($conn, "SELECT * FROM airplanes WHERE airplane_id='$airplane_id'");
$planes = mysqli_fetch_assoc($result2);
?>
<form method="POST" class="forms">
    <div class="divform">
    <label>Airplane Name</label><br>
    <input type="text" name="airplane_name" placeholder="Airplane Name" required><br><br>

    <label>Capacity</label><br>
    <input type="text" name="capacity" placeholder="capacity" required><br><br>

    <label>Airplane Status</label><br>
    <input type="text" name="airplane_status" placeholder="Airplane Status" required><br><br>

    <button name="submit4" class="submitbutton">Update</button>
    <p class="loginnote">Do you have an another account?</p><p class="login">
        <a href="dashboard.php" class="a4">Login</a></p>
        </div>
</form>
</div>
</body>
</html>