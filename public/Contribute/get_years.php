<?php
// Include database connection
include('../../private/db_connection.php');

// Get the university name from POST request
$university = isset($_POST['university']) ? $_POST['university'] : '';

if ($university) {
    // First get the university ID
    $sql = "SELECT UNIVERSITY_ID FROM UNIVERSITY WHERE UNIVERSITY_NAME = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $university);
    $stmt->execute();
    $result = $stmt->get_result();
    $university_data = $result->fetch_assoc();
    
    if ($university_data) {
        $university_id = $university_data['UNIVERSITY_ID'];
        
        // Now get the years for this university
        $years_sql = "SELECT year_name FROM year WHERE university_id = ? ORDER BY year_name";
        $years_stmt = $conn->prepare($years_sql);
        $years_stmt->bind_param("i", $university_id);
        $years_stmt->execute();
        $years_result = $years_stmt->get_result();
        
        $years = array();
        while ($row = $years_result->fetch_assoc()) {
            $years[] = $row['year_name'];
        }
        
        // Return years as JSON
        header('Content-Type: application/json');
        echo json_encode($years);
        
        $years_stmt->close();
    }
    $stmt->close();
}

$conn->close();
?>