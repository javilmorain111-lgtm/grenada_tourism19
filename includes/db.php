<?php
$servername = "mysql-3c5a4015-javilmorain111-5cc9.g.aivencloud.com";
$username = "avnadmin";
$password = "$2y$10$eaYq26g.cp.ydPv8KKffF.bXm..0ukwR0VXXVRG/dtAnxNY7qmIbq";
$dbname = "grenada_tourism1";
$port = 25830;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");
?>
