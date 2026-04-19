<?php
// Establishing a connection to the database named museum_db
$host ="localhost";
$user ="root";
$pass ="";
$db ="museum_db";

$conn = mysqli_connect($host, $user, $pass, $db);

// Shows if the connection to the database has failed
if (!$conn) {
	die("Connection failed! " . mysqli_connect_error());
}
?>