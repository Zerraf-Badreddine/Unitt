<?php
$servername = "35.234.125.76"; // Database IP address
$username = "root"; // Database username
$password = "yacinekerairajlwza3im"; // Database password
$dbname = "unitt_db"; // Replace with your database name (optional)

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, 3306); // 3306 is the default MySQL port

// // Check connection
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// } else {
//     echo "Connected successfully to the MySQL database!";
// }

// $sql = "SELECT * FROM example_table";

// // Execute query
// $result = $conn->query($sql);

// if ($result->num_rows > 0) {
//     // Fetch and display results
//     while ($row = $result->fetch_assoc()) {
//        print_r($row);
//     }
// } else {
//     echo "No records found.";
// }

// $arr = [ "dl" , "lsj" , "ljdf" , "jdo"];
// print_r( $arr);

// // Close connection
// $conn->close();
?>