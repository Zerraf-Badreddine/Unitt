<?php

$host = "localhost"; // Database IP address
$username = "root"; // Database username
$password = "123"; // Database password
$dbname = "unitt_db_local"; // Replace with your database name (optional)

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>