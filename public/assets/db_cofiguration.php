<?php
$servername = "35.234.125.76"; // Database IP address
$username = "root"; // Database username
$password = "yacinekerairajlwza3im"; // Database password
$dbname = "unitt_db"; // Replace with your database name (optional)

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, 3306); // 3306 is the default MySQL port

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully to the MySQL database!";
}

$sql = "INSERT INTO example_table (id, name) 
        VALUES ('123', 'mozejhfkezjgh')";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "New record inserted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
// Close connection
$conn->close();
?>