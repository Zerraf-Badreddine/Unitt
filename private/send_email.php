<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
require 'db_connection.php'; // Added this line for database connection

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Cache-Control: no-cache, must-revalidate');
header('Content-Type: application/json');

// Debug received data
error_log("Received POST data: " . print_r($_POST, true));

function sendJsonResponse($success, $message) {
    $response = json_encode(['success' => $success, 'message' => $message]);
    error_log("Sending response: " . $response);
    echo $response;
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Log the received data
    error_log("Processing POST request");
    
    // Sanitize form data
    $first_name = isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : '';
    $phone_number = isset($_POST['phone_number']) ? htmlspecialchars($_POST['phone_number']) : '';
    $email = isset($_POST['sender_email']) ? filter_var($_POST['sender_email'], FILTER_SANITIZE_EMAIL) : '';
    $message = isset($_POST['sender_message']) ? htmlspecialchars($_POST['sender_message']) : '';

    // Log sanitized data
    error_log("Sanitized data: first_name=$first_name, last_name=$last_name, phone=$phone_number, email=$email");

    // Check if required fields are filled
    if (empty($first_name) || empty($last_name) || empty($phone_number) || empty($email) || empty($message)) {
        sendJsonResponse(false, 'All fields are required.');
    }

    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'adm.unitt.db@gmail.com';
        $mail->Password = 'csgkdoeiviogerbw';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipient
        $mail->setFrom('adm.unitt.db@gmail.com', 'Unitt');
        $mail->addAddress('unitt.contact.sup@gmail.com', 'Recipient Name');

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Contact Form Submission';
        $mail->Body    = "You have received a new message from:<br>
                          Name: $first_name $last_name<br>
                          Phone: $phone_number<br>
                          Email: $email<br>
                          Message: $message";

        // Send email
        if ($mail->send()) {
            // After successful email, insert into database
            $sql = "INSERT INTO contact_messages (first_name, last_name, phone_number, email, message) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $first_name, $last_name, $phone_number, $email, $message);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            sendJsonResponse(true, 'Message has been sent successfully!');
        } else {
            error_log("PHPMailer failed to send but didn't throw exception");
            sendJsonResponse(false, 'Message could not be sent.');
        }
    } catch (Exception $e) {
        error_log("PHPMailer Exception: " . $e->getMessage());
        sendJsonResponse(false, "Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }
} else {
    sendJsonResponse(false, 'Invalid request method.');
}
?>