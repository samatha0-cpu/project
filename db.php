<?php
$host = "localhost";
$dbname = "city_rental_finder";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>