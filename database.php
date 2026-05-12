<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "library";
$port = "3307"; // Change this to match what you see in XAMPP


$con = mysqli_connect($host, $user, $pass, $db, $port);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>