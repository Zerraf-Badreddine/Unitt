<?php
include '../../../private/db_connection.php';  // Assuming db_connection.php contains the connection setup

// Check if selectedYear and selectedModule are set and valid
if (isset($_POST['selectedYear']) && isset($_POST['selectedModule'])) {
    $selectedYearName = $_POST['selectedYear'];  // Year name selected by the user
    $selectedModuleName = $_POST['selectedModule'];  // Module name selected by the user

    // First, fetch the year_id based on the selected year name
    $sqlYear = "SELECT ID_year FROM year WHERE year_name = ?";
    $stmtYear = $conn->prepare($sqlYear);
    $stmtYear->bind_param('s', $selectedYearName);
    $stmtYear->execute();
    $resultYear = $stmtYear->get_result();
    $yearId = null;
    if ($rowYear = $resultYear->fetch_assoc()) {
        $yearId = $rowYear['ID_year'];
    }
    $stmtYear->close();

    // Then, fetch the module_id based on the selected module name
    $sqlModule = "SELECT ID_module FROM modules_uh WHERE module_name = ?";
    $stmtModule = $conn->prepare($sqlModule);
    $stmtModule->bind_param('s', $selectedModuleName);
    $stmtModule->execute();
    $resultModule = $stmtModule->get_result();
    $moduleId = null;
    if ($rowModule = $resultModule->fetch_assoc()) {
        $moduleId = $rowModule['ID_module'];
    }
    $stmtModule->close();
    $ishandled = "accepted";
    // Fetch the cards with the correct year_id, module_id, and is_handled
    if ($yearId && $moduleId) {
        $sql = "SELECT * FROM contributions WHERE year_id = ? AND module_id = ? AND is_handled = ?"; // Assuming is_handled must be 1
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iis', $yearId, $moduleId, $ishandled);
        $stmt->execute();
        $result = $stmt->get_result();

        // Prepare the result to return in JSON format
        $cards = [];
        while ($row = $result->fetch_assoc()) {
            // Get contributor name from USERTABLE
            $sqlUser = "SELECT FNAME, LNAME FROM USER WHERE USERID = ?";
            $stmtUser = $conn->prepare($sqlUser);
            $stmtUser->bind_param('i', $row['user_id']);
            $stmtUser->execute();
            $resultUser = $stmtUser->get_result();
            $contributor = "";
            if ($userRow = $resultUser->fetch_assoc()) {
                $contributor = $userRow['FNAME'] . " " . $userRow['LNAME'];
            }
            $stmtUser->close();

            $card = [
                'cardId' => $row['ID_univ_req'],
                'contentType' => $row['content_type'],
                'description' => $row['description'],
                'uploadedFile' => base64_encode($row['uploaded_file']),  // Base64-encoded BLOB
                'title' => $row['title'],
                'contributor' => $contributor
            ];
            $cards[] = $card;
        }
        $stmt->close();

        // Send the cards as JSON response
        echo json_encode($cards);
    } else {
        echo json_encode(['error' => 'Invalid year or module']);
    }
}
?>
