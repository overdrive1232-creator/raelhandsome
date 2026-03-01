<!DOCTYPE html>
<style>
    body{
        background-image: url("airline5.avif");
        background-repeat: no-repeat;
        background-size: cover;
        width: auto;
        max-width: auto;
        height: auto;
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
.loginbutton{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px white;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 100px;
    padding-right: 105px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid white;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.loginbutton:hover{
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
.signupnote{
    color: white;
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
    color: black;
}
</style>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Airline Management System</h1>
    <li>Home</li>
    <li>Users</li>
    <li>Airplanes</li>
    <li>Flights</li>
    <li>About Us</li>
    <li>Contact Us</li>
</ul>
</nav>
<div class="formcontainer">
<h2>Login</h2>
<?php
require "login.php"
?>
<?php if ($error): ?>
    <p style="color:red; font-size:30px;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST" action="login.php">
    <label>Email</label><br>
    <input type="text" name="email" placeholder="Email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" placeholder="password" required><br>

    <button type="submit" name="submit" class="loginbutton">Login</button>
    <p class="signupnote">Don't have an account yet?</p><p class="signup">
        <a href="signup.php">Sign up</a></p>
</form>
</div>
</body>
</html>