<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session to access user ID (if logged in)
session_start();

// Response array
$response = ['success' => false, 'error' => ''];

// Check if the request is POST and file is uploaded
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // Database connection
    require_once '../../private/db_connection.php'; // Include your DB connection file

    // Collect form data
    $user_id = $_SESSION['user_id'] ?? null; // Get user ID if logged in
    $university_name = $_POST['university'] ?? '';
    $year_name = $_POST['year'] ?? '';
    $module_name = $_POST['module'] ?? '';
    $content_type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    $uploaded_file = $_FILES['file'];
    $title = $_POST['title'] ?? '';

    // Validate inputs
    if (empty($university_name) || empty($year_name) || empty($module_name) || empty($content_type) || empty($title)) {
        $response['error'] = 'All fields are required.';
        echo json_encode($response);
        exit;
    }

    // Resolve IDs for university, year, and module
    try {
        $stmt = $conn->prepare('SELECT UNIVERSITY_ID FROM UNIVERSITY WHERE UNIVERSITY_NAME = ?');
        $stmt->bind_param('s', $university_name);
        $stmt->execute();
        $stmt->bind_result($university_id);
        $stmt->fetch();
        $stmt->close();

        $stmt = $conn->prepare('SELECT ID_year FROM year WHERE year_name = ?');
        $stmt->bind_param('s', $year_name);
        $stmt->execute();
        $stmt->bind_result($year_id);
        $stmt->fetch();
        $stmt->close();

        $stmt = $conn->prepare('SELECT ID_module FROM modules_uh WHERE module_name = ?');
        $stmt->bind_param('s', $module_name);
        $stmt->execute();
        $stmt->bind_result($module_id);
        $stmt->fetch();
        $stmt->close();
    } catch (Exception $e) {
        $response['error'] = 'Failed to resolve IDs: ' . $e->getMessage();
        echo json_encode($response);
        exit;
    }

    // Validate file upload
    if ($uploaded_file['error'] !== UPLOAD_ERR_OK) {
        $response['error'] = 'File upload error.';
        echo json_encode($response);
        exit;
    }

    // Save the uploaded file as a blob
    $fileContent = file_get_contents($uploaded_file['tmp_name']);

    // Insert data into contribution table
    try {
        $stmt = $conn->prepare('
            INSERT INTO contributions (user_id, university_id, year_id, module_id, content_type, uploaded_file, description, title)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->bind_param('iiisssss', $user_id, $university_id, $year_id, $module_id, $content_type, $fileContent, $description, $title);
        $stmt->execute();
        $stmt->close();

        $response['success'] = true;
    } catch (Exception $e) {
        $response['error'] = 'Database error: ' . $e->getMessage();
    }
} else {
    $response['error'] = 'Invalid request.';
}

// Send JSON response
echo json_encode($response);
?>
