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
margin-left: 90px;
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
.signup{
    background-color: white;
    color: black;
    border-radius: 4px;
    box-shadow: 2px 2px 3px 4px white;
    font-size: 20px;
    width: 62px;
    cursor: pointer;
    padding: 5px;
}
a{
    text-decoration: none;
    color: white;
}
.submitplane{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px white;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 70px;
    padding-right: 70px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid white;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.submitplane:hover {
    background-color: white;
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
    <li><a href="passengers.php">Users</a></li>
    <li><a href="airplanes.php">Airplanes</a></li>
    <li>Flights</li>
    <li>About Us</li>
    <li>Contact Us</li>
</ul>
</nav>
<div class="formcontainer">
<h2>Add an Airplane</h2>
<form method="POST" action="addairplane.php">

<label>Airplane Name</label><br>
    <input type="text" name="airplane_name" placeholder="Airplane Name" required><br><br>

    <label>Capacity</label><br>
    <input type="text" name="capacity" placeholder="Capacity" required><br><br>

    <label>Status</label><br>
    <input type="text" name="airplane_status" placeholder="status" required><br><br>

    <button class="submitplane" type="submit" name="submit5">Add Airplane</button>
</form>

</div>
</body>
</html>