<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/assets/css/general-homepage.css">
    <link rel="stylesheet" href="public/assets/css/navbar.css">
    <link rel="stylesheet" href="public/assets/css/generalStyle.css">
    <link rel="stylesheet" href="public/assets/css/homepage.css">
    <link rel="stylesheet" href="public/assets/css/uni-noti-resp.css">
    <link rel="stylesheet" href="public/assets/css/posts-general-homepage.css">
    <link rel="stylesheet" href="public/assets/css/sidebar-styles.css">
    <link rel="stylesheet" href="public/assets/css/notifications-styles.css">
    <link rel="stylesheet" href="public/assets/css/add-post-styles.css">

    <script src="https://kit.fontawesome.com/206b034fad.js" crossorigin="anonymous"></script>
</head>
<title>Edit Post</title>

<body>

    <div class="container">
        <div class="header-section">
            <?php include 'public/components/navbar.php'; ?>
        </div>
        <div class="univerces-bar sidebar">
            <?php include 'public/components/sidebar.php'; ?>
        </div>
        <div class="posts-section">
            <div class="feed-container">
                <?php include 'public/components/edit_post.php'; ?>
            </div>
        </div>
        <div class="notifications-bar notifications-sidebar">
            <?php include 'public/components/notifications.php'; ?>
        </div>
        <?php include 'public/components/uni-noti-resp.php'; ?>
    </div>
    <script src="public/assets/js/edit_post.js"></script>
    <script src="public/assets/js/input_val_post.js"></script>
</body>


</html>
