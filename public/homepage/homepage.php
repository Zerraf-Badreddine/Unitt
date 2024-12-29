<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/general-homepage.css">
    <link rel="stylesheet" href="../assets/css/username_hover.css">
    <link rel="stylesheet" href="../assets/css/generalStyle.css">
    <link rel="stylesheet" href="../assets/css/homepage.css">
    <link rel="stylesheet" href="../assets/css/sidebar-styles.css">
    <link rel="stylesheet" href="../assets/css/notifications-styles.css">
    <link rel="stylesheet" href="../assets/css/notification_popup.css">
    <link rel="stylesheet" href="../assets/css/uni-noti-resp.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/post-styles.css">
    <link rel="stylesheet" href="../assets/css/user_post.css">

    <script src="https://kit.fontawesome.com/206b034fad.js" crossorigin="anonymous"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <title>Homepage</title>
</head>

<body>
    <div class="container">
        <div class="header-section">
            <?php include '../components/navbar.php'; ?>
        </div>
        <div class="univerces-bar sidebar">
            <?php include '../components/sidebar.php'; ?>

        </div>
        <div class="notifications-bar notifications-sidebar">
            <?php include '../components/notifications.php'; ?>
        </div>
        <div class="posts-section">
            <div class="feed-container" style="width: 100%;">
                <?php include '../components/search-home.php'; ?>
                <?php include '../../private/show-posts.php'; ?>
            </div>
        </div>
        <?php include '../components/uni-noti-resp.php'; ?>
    </div>
    <script src="../assets/js/homeSearch.js"></script>
    <script src="../assets/js/voting.js"></script>
    <script src="../assets/js/username_hover.js"></script>
    <script src="../assets/js/notification_popup.js"></script>
    <script src="../assets/js/user_post.js"></script>
    <script src="../assets/js/scroll-image-home.js"></script>
</body>

<script>
    function openReportModal(postId) {
        document.getElementById('reportModal').style.display = 'flex';
        document.getElementById('reportPostId').value = postId;
    }

    function closeReportModal() {
        document.getElementById('reportModal').style.display = 'none';
    }
</script>

</html>
