<?php include "db.php"; ?>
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
padding-bottom: 10px;
padding-top: 20px;
border: 4px solid white;
margin-top: 20px;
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
.a3{
    color: black;
}
.gender{
    font-size: 26px;
    text-align: center;
    padding-left: 75px;
    padding-right: 75px;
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
<h2>Register</h2>

<form method="POST" action="register.php" class="forms">
    <div class="divform">
    <label>Fullname</label><br>
    <input type="text" name="fullname" placeholder="Full name" required><br><br>

    <label>Email</label><br>
    <input type="text" name="email2" placeholder="Email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password2" placeholder="password" required><br><br>

    <label>Age</label><br>
    <input type="text" name="age" placeholder="Age" required><br><br>

    <label>Sex</label><br>
    <select name="sex" class="gender" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select><br><br>
</div>
<div class="divform">
    <label>Address</label><br>
    <input type="text" name="address" placeholder="Address" required><br><br>
    
    <label>Contact No.</label><br>
    <input type="text" name="contactno" placeholder="Contact No." required><br><br>

    <label>User Type</label><br>
    <input type="text" name="usertype" placeholder="User Type" required><br><br>

    <label>Date of Birth(yyyy/mm/dd)</label><br>
    <input type="text" name="dob" placeholder="Date of Birth" required><br><br>

    <button type="submit" name="submit2" class="submitbutton">Register</button>
    <p class="loginnote">Already have an account?</p><p class="login">
        <a href="dashboard.php" class="a3">Login</a></p>
        </div>
</form>
</div>
</body>
</html>