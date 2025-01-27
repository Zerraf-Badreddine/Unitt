<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once $_SERVER['DOCUMENT_ROOT'] . '/Unitt/config.php';
require '../../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(PRIVATE_PATH);
$dotenv->load();
function getUserDetails($userId)
{
    error_log("Fetching details for User ID: $userId");

    $conn = getDbConnection();
    if (!$conn) {
        throw new Exception("Database connection error.");
    }

    $stmt = $conn->prepare("SELECT REGISTER_EMAIL, FNAME, LNAME FROM USER WHERE USERID = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    error_log("User Details: " . json_encode($user));

    return $user;
}


function sendEmail($recipient, $subject, $htmlContent)
{
    $mail = new PHPMailer(true);

    try {
        // SMTP server configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email settings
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

function banUser($userId, $note, $duration)
{
    header('Content-Type: application/json'); // Set JSON header

    $conn = getDbConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        exit;
    }

    try {
        $conn->beginTransaction();

        // Check user privileges
        $stmt = $conn->prepare("SELECT PRIVILEGE FROM USER WHERE USERID = ?");
        $stmt->execute([$userId]);
        $targetPrivilege = $stmt->fetchColumn();

        if ($targetPrivilege === false) {
            throw new Exception("Target user does not exist.");
        }

        $currentPrivilege = $_SESSION['privilege'] ?? 0;

        if ($_SESSION['user_id'] === $userId) {
            throw new Exception("You cannot ban yourself.");
        }

        if ($currentPrivilege < $targetPrivilege) {
            throw new Exception("You do not have permission to ban this user.");
        }

        // Calculate ban end date
        $banEndDate = $duration ? date('Y-m-d H:i:s', strtotime("+$duration hours")) : null;

        // Update ban status in the database
        $stmt = $conn->prepare("UPDATE USER SET IS_DEL_BAN = 2 WHERE USERID = ?");
        $stmt->execute([$userId]);

        // Insert or update ban details
        $stmt = $conn->prepare("INSERT INTO banned_users (USER, note, ban_end_date) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE note = ?, ban_end_date = ?");
        $stmt->execute([$userId, $note, $banEndDate, $note, $banEndDate]);

        $conn->commit();

        // Log operation
        $adminId = $_SESSION['user_id'];
        $adminName = $_SESSION['username'];  // Assuming the username is stored in the session
        $targetUserName = getUserName($userId); // Function to fetch user's full name
        $opDetails = $banEndDate ? "Banned until $banEndDate. Reason: $note" : "Permanently banned. Reason: $note";
        logOperation($adminId, $adminName, $userId, $targetUserName, 'ban', $opDetails);

        // Send email notification
        $userDetails = getUserDetails($userId);
        if ($userDetails) {
            $userEmail = $userDetails['REGISTER_EMAIL'];
            $userName = $userDetails['FNAME'] . ' ' . $userDetails['LNAME'];
            $additionalInfo = "Reason: $note<br>Duration: " . ($duration ? "$duration hours" : "Permanent");

            $subject = "Account Ban Notification";
            $htmlContent = getEmailTemplate("ban", $userName, $additionalInfo);
            sendEmail($userEmail, $subject, $htmlContent);
        }

        echo json_encode(["success" => true, "message" => "User banned successfully."]);
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
        exit;
    }
}


?>