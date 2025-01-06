<?php
session_start();
require '../../../private/db_connection.php';
// Get the raw POST data (JSON)
$inputData = json_decode(file_get_contents('php://input'), true);

// Check if universityName is set in the input data
if (!isset($inputData['universityName'])) {
    echo json_encode(['success' => false, 'message' => 'University name is missing']);
    exit;
}

$universityName = $inputData['universityName'];

// Check if the user is logged in by checking if USERID is set in $_SESSION
if (!isset($_SESSION['USERID'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$userId = $_SESSION['USERID']; // Get the logged-in user ID

// Assuming you've already established a database connection ($conn)
$query = "SELECT UNIVERSITY_ID FROM UNIVERSITY WHERE UNIVERSITY_NAME = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $universityName); // Bind the university name to the query
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // If no university is found with that name
    echo json_encode(['success' => false, 'message' => 'University not found']);
    exit;
}

$university = $result->fetch_assoc();
$universityId = $university['UNIVERSITY_ID'];

// Now check if the user has already pinned this university
$query = "SELECT PINNED_UNIVERSITIES FROM USER WHERE USERID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    // Decode the pinned universities, ensure it's an array (even if it's NULL or empty)
    $pinnedUniversities = json_decode($user['PINNED_UNIVERSITIES'], true);
    if ($pinnedUniversities === null) {
        $pinnedUniversities = []; // Initialize as an empty array if it's null
    }

    // Check if the university is already pinned
    if (in_array($universityId, $pinnedUniversities)) {
        echo json_encode(['success' => false, 'message' => 'University already pinned']);
        exit;
    }

    // If not pinned yet, you can return success here
    echo json_encode(['success' => true, 'message' => 'University is pinnable']);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
?>
