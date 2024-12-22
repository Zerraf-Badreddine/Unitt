<?php
// Include database connection
include('../../private/db_connection.php');

// Get the year name from POST request
$year = isset($_POST['year']) ? $_POST['year'] : '';

if ($year) {
    // First get the year ID using year_name
    $sql = "SELECT ID_year FROM year WHERE year_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $year);
    $stmt->execute();
    $result = $stmt->get_result();
    $year_data = $result->fetch_assoc();

    if ($year_data) {
        $year_id = $year_data['ID_year'];

        // Now get the modules for this year
        $modules_sql = "SELECT module_name FROM modules_uh WHERE year_id = ? ORDER BY module_name";
        $modules_stmt = $conn->prepare($modules_sql);
        $modules_stmt->bind_param("i", $year_id);
        $modules_stmt->execute();
        $modules_result = $modules_stmt->get_result();

        $modules = array();
        while ($row = $modules_result->fetch_assoc()) {
            $modules[] = $row['module_name'];
        }

        // Return modules as JSON
        header('Content-Type: application/json');
        echo json_encode($modules);

        $modules_stmt->close();
    }
    $stmt->close();
}

$conn->close();
?>
