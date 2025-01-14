<?php
$host = "localhost"; // Database IP address
$username = "root"; // Database username
$password = "root_password"; // Database password
$dbname = "db_name"; // Replace with your database name (optional)

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>