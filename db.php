<?php
$host = "127.0.0.1";
$port = 3307;
$dbname = "lab_booking_system";
$user = "root";
$pass = "";
$conn = new mysqli($host, $user, $pass, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>