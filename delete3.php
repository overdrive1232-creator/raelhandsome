<?php
include "db.php";

$flight_id3 = $_GET['flight_id'];
mysqli_query($conn, "DELETE FROM flights WHERE flight_id='$flight_id3'");
header("Location: flights.php");
?>