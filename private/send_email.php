<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
require 'db_connection.php'; // Added this line for database connection
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Cache-Control: no-cache, must-revalidate');
header('Content-Type: application/json');

// Debug received data
error_log("Received POST data: " . print_r($_POST, true));

function sendJsonResponse($success, $message)
{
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
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipient
        $mail->setFrom('adm.unitt.db@gmail.com', 'Unitt');
        $mail->addAddress('unitt.contact.sup@gmail.com', 'Recipient Name');

        // Unique subject with a timestamp
        $mail->Subject = 'Contact Form Submission - ' . time();

        // Content
        $mail->isHTML(true);
        $mail->Body = "
        <div style='font-family: \"Poppins\", Arial, sans-serif; line-height: 1.6; color: #333; padding: 20px; background-color: #f9f9f9; border-radius: 10px; border: 1px solid #ddd;'>
            <h2 style='color: #7a5cfb; font-weight: 600; text-align: center; margin-bottom: 20px;'>📩 Unitt support</h2>
            <p style='font-size: 16px; margin: 10px 0;'><strong>Name:</strong> $first_name $last_name</p>
            <p style='font-size: 16px; margin: 10px 0;'><strong>Phone:</strong> $phone_number</p>
            <p style='font-size: 16px; margin: 10px 0;'><strong>Email:</strong> 
                <a href='mailto:$email' style='color: #7a5cfb; text-decoration: none;'>$email</a>
            </p>
            <p style='font-size: 16px; margin: 10px 0;'><strong>Message:</strong></p>
            <div style='background: #fff; border: 1px solid #ddd; border-left: 4px solid #7a5cfb; padding: 15px; margin: 15px 0; border-radius: 5px;'>
                $message
            </div>
        </div>";

        // Prevent email conversation threading
        $mail->MessageID = '<' . uniqid('message_', true) . '@example.com>';
        $mail->addCustomHeader('In-Reply-To', '');
        $mail->addCustomHeader('References', '');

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
