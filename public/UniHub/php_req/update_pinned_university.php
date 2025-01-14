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

// Ensure universityName and tool are passed in the request
if (!isset($inputData['universityName']) || !isset($inputData['tool'])) {
    echo json_encode(['success' => false, 'message' => 'Required parameters not provided']);
    exit;
}

$universityName = $inputData['universityName'];
$tool = $inputData['tool']; // 'pin' or 'unpin'
$userId = $_SESSION['USERID'];

// Get university ID
$query = "SELECT UNIVERSITY_ID FROM UNIVERSITY WHERE UNIVERSITY_NAME = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $universityName);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'University not found']);
    exit;
}

$university = $result->fetch_assoc();
$universityId = $university['UNIVERSITY_ID'];

// Get user's current pinned universities
$query = "SELECT PINNED_UNIVERSITIES FROM USER WHERE USERID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

// Decode the pinned universities JSON
$pinnedUniversities = json_decode($user['PINNED_UNIVERSITIES'], true) ?? [];

if ($tool === 'pin') {
    // Check if already pinned
    if (in_array($universityId, $pinnedUniversities)) {
        echo json_encode(['success' => false, 'message' => 'University already pinned']);
        exit;
    }
    // Add university to pinned list
    $pinnedUniversities[] = $universityId;
    $message = 'University successfully pinned';
} else if ($tool === 'unpin') {
    // Remove university from pinned list
    $key = array_search($universityId, $pinnedUniversities);
    if ($key === false) {
        echo json_encode(['success' => false, 'message' => 'University not found in pinned list']);
        exit;
    }
    unset($pinnedUniversities[$key]);
    $pinnedUniversities = array_values($pinnedUniversities); // Re-index array
    $message = 'University successfully unpinned';
}

// Update the user's pinned universities in the database
$pinnedUniversitiesJson = json_encode(array_values($pinnedUniversities));
$query = "UPDATE USER SET PINNED_UNIVERSITIES = ? WHERE USERID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('si', $pinnedUniversitiesJson, $userId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => $message]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}
?>