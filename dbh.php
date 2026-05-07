<?php
$server = "localhost";
$username = "root"; // Change to your DB username
$password = ""; // Change to your DB password
$dbname = "shoemart"; // Your DB name

$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
