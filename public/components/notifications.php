<?php
require '../../private/db_connection.php';

$receiverId = $_SESSION['USERID'];
$sql = "SELECT 
            NOTIFICATIONS.ID,
            NOTIFICATIONS.Type,
            NOTIFICATIONS.NotificationTime,
            NOTIFICATIONS.ContentId,
            CONCAT(USER.FNAME, ' ', USER.LNAME) AS Sender
        FROM 
            NOTIFICATIONS
        LEFT JOIN 
            USER ON NOTIFICATIONS.Sender = USER.USERID
        WHERE 
            NOTIFICATIONS.Receiver = ? 
            AND NOTIFICATIONS.Type IN ('Comment','Reply','BanNotice','NoViolation','ThankReporter','WarningReported','registerAccept','registerReject','uploadAccept','uploadReject','newUser')
        ORDER BY 
            NOTIFICATIONS.NotificationTime DESC
        LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $receiverId);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
}
$stmt->close();
$conn->close();
?>


<div class="notifications-sidebar">
    <div class="notifications-header">
        <h2>Notifications</h2>
        <a id="view-all-btn" class="mark-all-read" href="../homepage/notifications.php"
            onclick="return checkLogin(event);">View all</a>
    </div>

    <?php
    $groupedNotifications = [
        'Comments & Replies' => [],
        'Account Warnings' => [],
        'Account Updates' => [],
        'Upload Status' => [],
        'Gratitude Notices' => [],
        'Warnings' => []
    ];

    foreach ($notifications as $notification) {
        if (in_array($notification['Type'], ['Comment', 'Reply'])) {
            $groupedNotifications['Comments & Replies'][] = $notification;
        } elseif (in_array($notification['Type'], ['BanNotice', 'NoViolation'])) {
            $groupedNotifications['Report Updates'][] = $notification;
        } elseif (in_array($notification['Type'], ['registerAccept', 'registerReject', 'newUser'])) {
            $groupedNotifications['Account Updates'][] = $notification;
        } elseif (in_array($notification['Type'], ['uploadAccept', 'uploadReject'])) {
            $groupedNotifications['Upload Status'][] = $notification;
        } elseif ($notification['Type'] === 'ThankReporter') {
            $groupedNotifications['Gratitude Notices'][] = $notification;
        } elseif ($notification['Type'] === 'WarningReported') {
            $groupedNotifications['Warnings'][] = $notification;
        }
    }
    ?>

    <?php if (!array_filter($groupedNotifications)): ?>
        <div class="no-notifications">
            <p>No notifications available.</p>
        </div>
    <?php else: ?>
        <?php foreach ($groupedNotifications as $header => $notificationsGroup): ?>
            <?php if (!empty($notificationsGroup)): ?>
                <div class="notifications-section">
                    <h3><?= htmlspecialchars($header) ?></h3>
                    <?php foreach ($notificationsGroup as $notification): ?>
                        <div class="notification-item <?= strtolower($notification['Type']) ?>-notification"
                            id="notification-<?= $notification['ID'] ?>">
                            <?php
                            $icon = '';
                            $message = '';
                            $postLink = "../posts/post.php?id=" . htmlspecialchars($notification['ContentId']);

                            switch ($notification['Type']) {
                                case 'Comment':
                                    $icon = 'fas fa-comment';
                                    $message = "<strong>" . htmlspecialchars($notification['Sender']) . "</strong> commented on your post. <a href=\"$postLink\" class=\"notification-link\">View Post</a>";
                                    break;
                                case 'Reply':
                                    $icon = 'fas fa-comment';
                                    $message = "<strong>" . htmlspecialchars($notification['Sender']) . "</strong> replied to your comment. <a href=\"$postLink\" class=\"notification-link\">View Post</a>";
                                    break;
                                case 'BanNotice':
                                    $icon = 'fas fa-ban';
                                    $message = "The account you reported has been banned.";
                                    break;
                                case 'NoViolation':
                                    $icon = 'fas fa-check-circle';
                                    $message = "No violation was found in the activity you reported.";
                                    break;
                                case 'ThankReporter':
                                    $icon = 'fas fa-handshake';
                                    $message = "Thank you for your report. We appreciate your efforts.";
                                    break;
                                case 'WarningReported':
                                    $icon = 'fas fa-exclamation-triangle';
                                    $message = "Your activity has been found to violate our guidelines.";
                                    break;
                                case 'registerAccept':
                                    $icon = 'fas fa-check-circle';
                                    $message = "Your registration has been accepted.";
                                    break;
                                case 'registerReject':
                                    $icon = 'fas fa-times-circle';
                                    $message = "Your registration has been rejected.";
                                    break;
                                case 'uploadAccept':
                                    $icon = 'fas fa-check-circle';
                                    $message = "Your upload has been accepted.";
                                    break;
                                case 'uploadReject':
                                    $icon = 'fas fa-times-circle';
                                    $message = "Your upload has been rejected.";
                                    break;
                                case 'newUser':
                                    $icon = 'fas fa-user-plus';
                                    $receiverId = $_SESSION['USERID'];
                                    $profileLink = "../profile/Profile.php?userid=" . htmlspecialchars($receiverId);
                                    $message = "Welcome to Unitt, finish customizing your profile here: <a href=\"$profileLink\" class=\"notification-link\">View Profile</a>";
                                    break;
                            }
                            ?>
                            <i class="<?= $icon ?>"></i>
                            <div class="notification-text">
                                <p><?= $message ?></p>
                                <span class="notification-time"><?= htmlspecialchars($notification['NotificationTime']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
