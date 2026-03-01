<?php
session_start();
include("db.php");
$error = "";
if(isset($_POST['submit'])){
$email = $_POST['email'];
$password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION["user_id"] = $row['user_id'];
    $_SESSION["email"] = $email;
    $_SESSION["password"] = $password;
    $_SESSION["user_type"] = $row['user_type'];
    $_SESSION["name"] = $row['name'];
    $_SESSION["status"] = $row['status'];
    if($row['user_type'] == 'manager'&&$row['status'] =='approved'){
    header("Location: homepage.php");
    }
    else if($row['user_type'] == 'passenger'&&$row['status'] =='approved'){
        header("Location: userhomepage.php");
    }
    else {
        echo '<script>
        window.location.href = "dashboard.php";
        alert("Login failed, Account not approved")</script>';
    }
    exit();
}
    else {
    echo '<script>
    window.location.href = "dashboard.php";
    alert("Login failed, Invalid email or password")</script>';
}
}
?>