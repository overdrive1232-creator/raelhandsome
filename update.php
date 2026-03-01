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
padding-bottom: 50px;
padding-top: 20px;
border: 4px solid white;
margin-top: 100px;
background-color: black;
width: 600px;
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
    padding-right: 82px;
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
.divform{
padding: 14px;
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
<h2>Edit</h2>

<?php
include "db.php";
$user_id2 = $_GET['user_id'];

if(isset($_POST['submit3'])) {
$fullname2 = $_POST['fullname2'];
$email2 = $_POST['email3'];
$password2 = $_POST['password3'];
$age2 = $_POST['age2'];
$sex2 = $_POST['sex2'];
$address2 = $_POST['address2'];
$contactno2 = $_POST['contactno2'];
$usertype2 = $_POST['usertype2'];
$dob2 = $_POST['dob2'];

mysqli_query($conn, "UPDATE users SET name='$fullname2', email='$email2', 
password='$password2', age='$age2', sex='$sex2', address='$address2', 
contactno='$contactno2', user_type='$usertype2', date_of_birth='$dob2' WHERE
user_id='$user_id2'");
header("Location: passengers.php");
}
$result = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id2'");
$user = mysqli_fetch_assoc($result);
?>
<form method="POST" class="forms">
    <div class="divform">
    <label>Fullname</label><br>
    <input type="text" name="fullname2" placeholder="Full name" required><br><br>

    <label>Email</label><br>
    <input type="text" name="email3" placeholder="Email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password3" placeholder="password" required><br><br>

    <label>Age</label><br>
    <input type="text" name="age2" placeholder="Age" required><br><br>

    <label>Sex</label><br>
    <input type="text" name="sex2" placeholder="Sex" required><br><br>
</div>
<div class="divform">
    <label>Address</label><br>
    <input type="text" name="address2" placeholder="Address" required><br><br>
    
    <label>Contact No.</label><br>
    <input type="text" name="contactno2" placeholder="Contact No." required><br><br>

    <label>User Type</label><br>
    <input type="text" name="usertype2" placeholder="User Type" required><br><br>

    <label>Date of Birth(yyyy/mm/dd)</label><br>
    <input type="text" name="dob2" placeholder="Date of Birth" required><br><br>

    <button name="submit3" class="submitbutton">Update</button>
    <p class="loginnote">Do you have an another account?</p><p class="login">
        <a href="dashboard.php" class="a4">Login</a></p>
        </div>
</form>
</div>
</body>
</html>