<?php

require_once './users.php';

function notifyUnbannedUsers()
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection error while sending unban notifications.");
        return;
    }

    try {
        // Fetch users who have expired bans and haven't been notified
        $stmt = $conn->prepare("
            SELECT u.USERID, u.REGISTER_EMAIL, u.FNAME, u.LNAME
            FROM USER u
            INNER JOIN banned_users b ON u.USERID = b.USER
            WHERE b.notified = 0 AND b.ban_end_date <= NOW()
        ");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($users as $user) {
            $userEmail = $user['REGISTER_EMAIL'];
            $userName = $user['FNAME'] . ' ' . $user['LNAME'];

            // Generate email content
            $subject = "Account Unban Notification";
            $additionalInfo = "Your account has been restored. You may now access all features.";
            $htmlContent = getEmailTemplate("unban", $userName, $additionalInfo);

            // Send email notification
            sendEmail($userEmail, $subject, $htmlContent);

            // Update database: unban the user and mark as notified
            $stmt = $conn->prepare("DELETE FROM banned_users WHERE USER = ?");
            $stmt->execute([$user['USERID']]);

            $stmt = $conn->prepare("UPDATE USER SET IS_DEL_BAN = 0 WHERE USERID = ?");
            $stmt->execute([$user['USERID']]);
        }
    } catch (Exception $e) {
        error_log("Failed to send unban notifications: " . $e->getMessage());
    }
}

?>