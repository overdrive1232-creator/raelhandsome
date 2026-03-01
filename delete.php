<?php
include "db.php";

$user_id = $_GET['user_id'];
mysqli_query($conn, "DELETE FROM users WHERE user_id='$user_id'");
header("Location: passengers.php");
?>