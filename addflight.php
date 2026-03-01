<?php
include "db.php";
$flight_name = $_POST['flight_name'];
$airplane_id = $_POST['airplane_id'];
$departure = $_POST['departure'];
$from = $_POST['from'];
$to = $_POST['to'];
$flight_date = $_POST['flight_date'];
$ticket_price = $_POST['ticket_price'];

$sql3 = "INSERT INTO flights(flight_name, airplane_id, departure, origin, destination, flight_date, 
ticket_price)
VALUES('$flight_name','$airplane_id','$departure','$from','$to','$flight_date','$ticket_price');";
mysqli_query($conn, $sql3);
header("Location: flights.php");
?>