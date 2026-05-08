<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "events";
$port = 3305;

// Create connection
$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>