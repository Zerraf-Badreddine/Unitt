<?php
require 'db_connection.php'; // Include database connection

$sql = "SELECT univ_name, univ_logo FROM university";
$result = $conn->query($sql); 

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<h3>" . htmlspecialchars($row['univ_name']) . "</h3>";
        echo '<img src="data:image/jpeg;base64,' . base64_encode($row['univ_logo']) . '" alt="University Logo" style="width:200px;">';
    }
} else {
    echo "No data found.";
}

$conn->close();
?>
