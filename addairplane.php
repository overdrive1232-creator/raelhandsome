<?php
include "db.php";
$airplane_name = $_POST['airplane_name'];
$capacity = $_POST['capacity'];
$airplane_status = $_POST['airplane_status'];

$sql2 = "INSERT INTO airplanes(airplane_name, capacity, airplane_status)
VALUES('$airplane_name','$capacity','$airplane_status');";
mysqli_query($conn, $sql2);
header("Location: airplanes.php");
?>