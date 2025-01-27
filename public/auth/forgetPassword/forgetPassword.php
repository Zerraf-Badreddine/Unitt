<?php
require '../../../private/db_connection.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/Unitt/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(PRIVATE_PATH);
$dotenv->load();
function sendEmail($recipient, $subject, $htmlContent)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME']; // Replace with environment variables for security
        $mail->Password = $_ENV['MAIL_PASSWORD'];       // Replace with environment variables for security
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('no-reply@unitt.edu', 'UNITT');
        $mail->addAddress($recipient);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlContent;

        $mail->send();
        error_log("Email sent successfully to $recipient");
    } catch (Exception $e) {
        error_log("Failed to send email: " . $mail->ErrorInfo);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["email"])) {
        $email = $_POST["email"];
        
        // Check if email exists in the database
        $stmt = $conn->prepare("SELECT USERID FROM USER WHERE REGISTER_EMAIL = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            // Fetch the user's ID
            $row = $result->fetch_assoc();
            $userId = $row['USERID'];

            // Generate a secure reset token and expiration time
            $token = bin2hex(random_bytes(32)); // 64-character random string
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token valid for 1 hour

            // Save the token to the database
            $insertStmt = $conn->prepare("INSERT INTO PASSWORD_RESET (RESET_TOKEN, USER_ID, TOKEN_EXPIRY) VALUES (?, ?, ?)");
            $insertStmt->bind_param("sis", $token, $userId, $expiry);
            $insertStmt->execute();

            // Prepare the email content
            $resetLink = "http://localhost/Unitt/public/auth/forgetPassword/changePassword.php?token=" . urlencode($token);
            $subject = "Password Reset Request";
            $htmlContent = "
                <h1>Reset Your Password</h1>
                <p>We received a request to reset your password. Click the link below to reset it:</p>
                <a href='$resetLink'>Reset Password</a>
                <p>If you did not request a password reset, please ignore this email.</p>
            ";

            // Send the email
            sendEmail($email, $subject, $htmlContent);

            // Redirect to a success page
            header("Location: requestSend.php");
            exit;
        } else {
            // Email not found, redirect to a failure page
            header("Location: fail.php");
            exit;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../../assets/css/forgetPassword.css" />
    <title>Forget Paasword</title>
</head>

<body>
    <form action="#" method="POST">
        <div class="form">
            <div class="title">Reset Password</div>
            <p>Enter your Email address and we will send you instructions to reset your password</p>
            <div class="input-field">
                <input type="email" placeholder="" required name="email">
                <label><i class="fa-solid fa-envelope"></i> email</label>
            </div>
            <input type="submit" value="send Link" class="btn solid" />
            <a href="../SignInUp.php">
                <p id="back">back to login page</p>
            </a>
        </div>
    </form>
    <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>

</body>

</html>