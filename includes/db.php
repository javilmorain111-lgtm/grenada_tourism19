<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "grenada_tourism1";
$port = 3306; // Updated port for MySQL

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");
?>
