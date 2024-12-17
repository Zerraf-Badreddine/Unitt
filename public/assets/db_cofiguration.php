<?php

function getDbConnection() {
    $host = "sql103.infinityfree.com"; // Use localhost for XAMPP
    $db_name = "if0_37843338_unitt"; // Your local database name
    $username = "if0_37843338"; // Default XAMPP username
    $password = "yacinekerairajl"; // Default XAMPP password is empty

    $conn = new mysqli($host, $username, $password, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "Connection successful!"; // Add this to indicate success
    return $conn;
}

// Call the function and test it
getDbConnection();
?>