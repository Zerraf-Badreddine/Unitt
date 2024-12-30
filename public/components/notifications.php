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
            AND NOTIFICATIONS.Type IN ('Comment', 'Reply')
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

<div class="notifications-section">
    <h3>Comments & Replies</h3>
    <?php if (empty($notifications)): ?>
        <p>No notifications available.</p>
    <?php else: ?>
        <?php foreach ($notifications as $notification): ?>
            <div class="notification-item <?= strtolower($notification['Type']) ?>-notification"
                id="notification-<?= $notification['ID'] ?>">
                <i class="fas fa-comment"></i>
                <div class="notification-text">
                    <?php
                    $postLink = "../posts/post.php?id=" . htmlspecialchars($notification['ContentId']);
                    ?>
                    <?php if ($notification['Type'] === 'Comment'): ?>
                        <p>
                            <strong><?= htmlspecialchars($notification['Sender']) ?></strong>
                            commented on your post.
                            <a href="<?= $postLink ?>" class="notification-link">View Post</a>
                        </p>
                    <?php elseif ($notification['Type'] === 'Reply'): ?>
                        <p>
                            <strong><?= htmlspecialchars($notification['Sender']) ?></strong>
                            replied to your comment.
                            <a href="<?= $postLink ?>" class="notification-link">View Post</a>
                        </p>
                    <?php endif; ?>
                    <span class="notification-time"><?= htmlspecialchars($notification['NotificationTime']) ?></span>
                </div>
                <button class="remove-notification" onclick="removeNotification(<?= $notification['ID'] ?>)"><i class="fa-solid fa-x"></i></button>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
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
