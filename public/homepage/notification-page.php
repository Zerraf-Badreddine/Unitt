<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/general-homepage.css">
    <link rel="stylesheet" href="../assets/css/notification-page-styles.css">

    <script src="https://kit.fontawesome.com/206b034fad.js" crossorigin="anonymous"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <title>Notifications</title>
</head>

<body>
    <div class="notifications-content">
        <div class="notifications-sidebar">
            <div class="notifications-header">
                <h2>Notifications</h2>
                <button class="mark-all-read">Mark All as Read</button>
            </div>

            <div class="notifications-section">
                <div class="notification-item comment-notification">
                    <i class="fas fa-comment"></i>
                    <div class="notification-text">
                        <p><strong>User123</strong> commented on your post.</p>
                        <span class="notification-time">10 minutes ago</span>
                    </div>
                </div>
                <div class="notification-item comment-notification">
                    <i class="fas fa-comment"></i>
                    <div class="notification-text">
                        <p><strong>User123</strong> commented on your post.</p>
                        <span class="notification-time">10 minutes ago</span>
                    </div>
                </div>
                <div class="notification-item reply-notification">
                    <i class="fas fa-comment"></i>
                    <div class="notification-text">
                        <p><strong>User456</strong> replied to your comment.</p>
                        <span class="notification-time">30 minutes ago</span>
                    </div>
                </div>
                <div class="notification-item approval-notification">
                    <i class="fas fa-check-circle"></i>
                    <div class="notification-text">
                        <p>Your upload has been approved.</p>
                        <span class="notification-time">1 hour ago</span>
                    </div>
                </div>
                <div class="notification-item approval-notification">
                    <i class="fas fa-times-circle"></i>
                    <div class="notification-text">
                        <p>Your upload was denied.</p>
                        <span class="notification-time">3 hours ago</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
