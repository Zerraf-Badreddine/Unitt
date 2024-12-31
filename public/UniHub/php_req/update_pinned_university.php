<?php
session_start();
require '../../../private/db_connection.php';
// Make sure that the incoming request is JSON and parse it
$inputData = json_decode(file_get_contents('php://input'), true);

// Check if the user is logged in by checking if USERID is set in $_SESSION
if (!isset($_SESSION['USERID'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Ensure universityName is passed in the request
if (!isset($inputData['universityName'])) {
    echo json_encode(['success' => false, 'message' => 'University name not provided']);
    exit;
}

$universityName = $inputData['universityName']; // Get the university name from the request body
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
    // Decode the pinned universities JSON if it exists
    $pinnedUniversities = json_decode($user['PINNED_UNIVERSITIES'], true);

    if ($pinnedUniversities === null) {
        $pinnedUniversities = []; // Initialize as an empty array if it's null
    }

    // Check if the university is already pinned
    if (in_array($universityId, $pinnedUniversities)) {
        echo json_encode(['success' => false, 'message' => 'University already pinned']);
        exit;
    }

    // Add the university ID to the pinned universities array
    $pinnedUniversities[] = $universityId;

    // Update the user's pinned universities in the database
    $pinnedUniversitiesJson = json_encode($pinnedUniversities);
    $query = "UPDATE USER SET PINNED_UNIVERSITIES = ? WHERE USERID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $pinnedUniversitiesJson, $userId);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'University successfully pinned']);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
?>
