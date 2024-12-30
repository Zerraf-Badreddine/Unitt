<?php
include '../../private/db_connection.php';

$receiverId = $_SESSION['USERID'];
$sql = "SELECT 
            NOTIFICATIONS.ID,
            NOTIFICATIONS.Type,
            NOTIFICATIONS.NotificationTime,
            NOTIFICATIONS.ContentId,
            CONCAT(USER.FNAME, ' ', USER.LNAME) AS Sender
        FROM 
            NOTIFICATIONS
        JOIN 
            USER ON NOTIFICATIONS.Sender = USER.USERID
        WHERE 
            NOTIFICATIONS.Receiver = ? 
            AND NOTIFICATIONS.Type IN ('Comment', 'Reply', 'BanNotice', 'NoViolation', 'WarningReporter', 'WarningReported', 'registerAccept', 'registerReject', 'uploadAccept', 'uploadReject')
        ORDER BY 
            NOTIFICATIONS.NotificationTime DESC";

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
        <a id="view-all-btn" class="mark-all-read">View All</a>
    </div>

    <?php
    $groupedNotifications = [
        'Comments & Replies' => [],
        'Account Warnings' => [],
        'Account Updates' => [],
        'Warnings' => [],
        'Upload Status' => []
    ];

    foreach ($notifications as $notification) {
        if (in_array($notification['Type'], ['Comment', 'Reply'])) {
            $groupedNotifications['Comments & Replies'][] = $notification;
        } elseif ($notification['Type'] === 'BanNotice' || $notification['Type'] === 'NoViolation') {
            $groupedNotifications['Account Warnings'][] = $notification;
        } elseif ($notification['Type'] === 'WarningReporter' || $notification['Type'] === 'WarningReported') {
            $groupedNotifications['Warnings'][] = $notification;
        } elseif ($notification['Type'] === 'registerAccept' || $notification['Type'] === 'registerReject') {
            $groupedNotifications['Account Updates'][] = $notification;
        } elseif ($notification['Type'] === 'uploadAccept' || $notification['Type'] === 'uploadReject') {
            $groupedNotifications['Upload Status'][] = $notification;
        }
    }
    ?>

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
                                $message = "Your account has been banned.";
                                break;
                            case 'NoViolation':
                                $icon = 'fas fa-check-circle';
                                $message = "No violation was found in your account activity.";
                                break;
                            case 'WarningReporter':
                                $icon = 'fas fa-exclamation-circle';
                                $message = "Your report was not accepted.";
                                break;
                            case 'WarningReported':
                                $icon = 'fas fa-exclamation-triangle';
                                $message = "Your activity has been reported for a warning.";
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
                        }
                        ?>

                        <i class="<?= $icon ?>"></i>
                        <div class="notification-text">
                            <p><?= $message ?></p>
                            <span class="notification-time"><?= htmlspecialchars($notification['NotificationTime']) ?></span>
                        </div>
                        <button class="remove-notification" onclick="removeNotification(<?= $notification['ID'] ?>)"><i
                                class="fa-solid fa-x"></i></button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<script>
    function removeNotification(notificationId) {
        fetch('../../private/remove-notification.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: notificationId }),
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('notification-' + notificationId).remove();
                } else {
                    alert('Failed to remove notification.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
</script>
