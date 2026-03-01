<?php
include "db.php";
$stats = "pending";
$fullname = $_POST['fullname'];
$email = $_POST['email2'];
$password = $_POST['password2'];
$age = $_POST['age'];
$sex = $_POST['sex'];
$address = $_POST['address'];
$contactno = $_POST['contactno'];
$usertype = $_POST['usertype'];
$dob = $_POST['dob'];

$sql = "INSERT INTO users(name, email, password, age, sex, address, contactno, user_type, date_of_birth, status)
VALUES('$fullname', '$email', '$password', '$age', '$sex', '$address', '$contactno', '$usertype', '$dob', '$stats');";
mysqli_query($conn, $sql);
header("Location: dashboard.php");
?>