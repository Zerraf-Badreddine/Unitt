<?php
require_once __DIR__ . '/../../vendor/autoload.php';
include "../../private/db_connection.php";

use Ilovepdf\CompressTask;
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
    if (!$conn) {
        $response['error'] = 'Database connection failed';
        echo json_encode($response);
        exit;
    }

    // Collect form data
    try {
        // Check if the user is logged in
        $user_id = $_SESSION['USERID'] ?? null;
        if ($user_id === null) {
            throw new Exception('You must be logged in to contribute.');
        }
    
        // If user is logged in, proceed with other logic
        $university_name = $_POST['university'] ?? '';
        $year_name = $_POST['year'] ?? '';
        $module_name = $_POST['module'] ?? '';
        $content_type = $_POST['type'] ?? '';
        $description = $_POST['description'] ?? '';
        $uploaded_file = $_FILES['file'];
        $title = $_POST['title'] ?? '';
    
        // Continue with the rest of the form validation and processing logic...
        
    } catch (Exception $e) {
        // Handle the exception, e.g., return a specific error message
        $response['error'] = $e->getMessage();
        echo json_encode($response);
        exit;  // Optional: Stop the script after sending the response
    }
    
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
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Validate file upload
    if ($uploaded_file['error'] !== UPLOAD_ERR_OK) {
        $response['error'] = 'File upload error.';
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Validate and rename the uploaded file
    $originalFileName = $uploaded_file['name'];
    $uploadedFileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);

    // Check if the uploaded file is a PDF
    if (strtolower($uploadedFileExtension) !== 'pdf') {
        $response['error'] = 'Only PDF files are supported.';
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Define a path for the renamed file
    $renamedFilePath = sys_get_temp_dir() . '/' . uniqid('upload_', true) . '.pdf';

    // Rename the temporary file to have a .pdf extension
    if (!move_uploaded_file($uploaded_file['tmp_name'], $renamedFilePath)) {
        $response['error'] = 'Failed to rename uploaded file.';
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Compress the PDF file using iLovePDF API
    try {
        // Initialize iLovePDF API
        $myTask = new CompressTask(
            'project_public_189deb4852310f729609a636063725d8_hHB83d8dfb7482a96bf6fcac3cb25e6c22d3e',
            'secret_key_067bb2ce5883b1103699ece7c33c4eff_kiUX9325067462368d7e67b89257e78297d41'
        );

        // Add the renamed file to the compression task
        $file = $myTask->addFile($renamedFilePath);

        // Set the compression level
        $myTask->setCompressionLevel('recommended');

        // Execute the compression
        $myTask->execute();

        // Define the download path for the compressed file
        $downloadPath = './temp_contributions/' . uniqid('messi_', true) . '.pdf';

        // Download the compressed file
        $myTask->download(dirname($renamedFilePath));

        // Read the compressed file's content
        $compressedFileContent = file_get_contents($renamedFilePath);

        // Cleanup: delete the temporary and compressed files
        unlink($renamedFilePath);
    } catch (Exception $e) {
        $response['error'] = 'Compression failed: ' . $e->getMessage();
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }


    // Insert compressed file into the database as a BLOB
    try {
        $stmt = $conn->prepare('
            INSERT INTO contributions (user_id, university_id, year_id, module_id, content_type, uploaded_file, description, title)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->bind_param('iiisssss', $user_id, $university_id, $year_id, $module_id, $content_type, $compressedFileContent, $description, $title);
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
