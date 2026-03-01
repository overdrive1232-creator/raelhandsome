<?php
include "db.php";

$airplane_id = $_GET['airplane_id'];
mysqli_query($conn, "DELETE FROM airplanes WHERE airplane_id='$airplane_id'");
header("Location: airplanes.php");
?>