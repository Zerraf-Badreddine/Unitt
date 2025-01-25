<?php
session_start();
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
            AND NOTIFICATIONS.Type IN ('Comment', 'Reply', 'BanNotice', 'NoViolation', 'ThankReporter', 'WarningReported', 'registerAccept', 'registerReject', 'uploadAccept', 'uploadReject', 'newUser')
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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/general-homepage.css">
    <link rel="stylesheet" href="../assets/css/generalStyle.css">
    <link rel="stylesheet" href="../assets/css/notification_page.css">
    <link rel="stylesheet" href="../assets/css/uni-noti-resp.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">

    <script src="https://kit.fontawesome.com/206b034fad.js" crossorigin="anonymous"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet">

    <title>Notifications</title>
</head>

<body>
    <div class="container">
        <div class="header-section">
            <?php include '../components/navbar.php'; ?>
        </div>
        <div class="notifications-page">
            <div class="notifications-header">
                <h2>Notifications</h2>
                <button id="clear-all-btn" onclick="clearAllNotifications()">Clear All</button>
            </div>
            <div class="notifications-content">
                <?php if (!empty($notifications)): ?>
                    <?php
                    $groupedNotifications = [
                        'Comments & Replies' => [],
                        'Report Updates' => [],
                        'Account Updates' => [],
                        'Upload Status' => [],
                        'Gratitude Notices' => [],
                        'Warnings' => []
                    ];

                    foreach ($notifications as $notification) {
                        if (in_array($notification['Type'], ['Comment', 'Reply'])) {
                            $groupedNotifications['Comments & Replies'][] = $notification;
                        } elseif (in_array($notification['Type'], ['BanNotice', 'NoViolation'])) {
                            $groupedNotifications['Account Warnings'][] = $notification;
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

                    <?php foreach ($groupedNotifications as $header => $notificationsGroup): ?>
                        <?php if (!empty($notificationsGroup)): ?>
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
                                            $icon = 'fas fa-reply';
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
                                            $profileLink = "../profile/Profile.php?userid=" . htmlspecialchars($receiverId);
                                            $message = "Welcome to Unitt, please finish customizing your profile. <a href=\"$profileLink\" class=\"notification-link\">View Profile</a>";
                                            break;
                                    }
                                    ?>
                                    <i class="<?= $icon ?>"></i>
                                    <div class="notification-text">
                                        <p><?= $message ?></p>
                                        <span
                                            class="notification-time"><?= htmlspecialchars($notification['NotificationTime']) ?></span>
                                    </div>
                                    <button class="remove-btn" onclick="removeNotification(<?= $notification['ID'] ?>)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No notifications available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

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

    function clearAllNotifications() {
        fetch('../../private/remove-all-notifications.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelector('.notifications-content').innerHTML = '<p>No notifications available.</p>';
                } else {
                    alert('Failed to clear notifications.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

</script>

</html>
