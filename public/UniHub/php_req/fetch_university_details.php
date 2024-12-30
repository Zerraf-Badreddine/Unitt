<?php
if (isset($_GET['university_name'])) {
    $university_name = strtoupper($_GET['university_name']);

    include('../../../private/db_connection.php');

    $query = "SELECT UNIVERSITY_ID, UNIVERSITY_FULL_NAME, UNIVERSITY_LOGO FROM UNIVERSITY WHERE UNIVERSITY_NAME = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $university_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $universityId = $row['UNIVERSITY_ID'];
        $universityFullName = $row['UNIVERSITY_FULL_NAME'];
        $logoData = $row['UNIVERSITY_LOGO'];

        $yearQuery = "SELECT year_name FROM year WHERE university_id = ?";
        $yearStmt = $conn->prepare($yearQuery);
        $yearStmt->bind_param("i", $universityId);
        $yearStmt->execute();
        $yearResult = $yearStmt->get_result();

        $years = [];
        while ($yearRow = $yearResult->fetch_assoc()) {
            $years[] = $yearRow['year_name'];
        }

        $moduleQuery = "
            SELECT modules_uh.ID_module, modules_uh.module_name, year.year_name
            FROM year
            JOIN modules_uh ON year.ID_year = modules_uh.year_id
            WHERE year.university_id = ?;
        ";
        $moduleStmt = $conn->prepare($moduleQuery);
        $moduleStmt->bind_param("i", $universityId);
        $moduleStmt->execute();
        $moduleResult = $moduleStmt->get_result();

        $modules = [];
        while ($moduleRow = $moduleResult->fetch_assoc()) {
            $modules[] = [
                'module_name' => $moduleRow['module_name'],
                'year_name' => $moduleRow['year_name']
            ];
        }

        echo json_encode([
            'full_name' => $universityFullName,
            'logo' => base64_encode($logoData),
            'years' => $years,
            'modules' => $modules
        ]);
    } else {
        echo json_encode(['error' => 'University not found']);
    }

    $stmt->close();
    $yearStmt->close();
    $conn->close();
}