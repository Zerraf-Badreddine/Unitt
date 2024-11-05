<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/general.css">
    <link rel="stylesheet" href="assets/css/homepage.css">
    <link rel="stylesheet" href="assets/css/sidebar-styles.css">
    <link rel="stylesheet" href="assets/css/notifications-styles.css">
    <link rel="stylesheet" href="assets/css/post-styles.css">
    <link rel="stylesheet" href="assets/css/uni-noti-resp.css">
    <link rel="stylesheet" href="assets/css/navbar.css">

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
        <div class="header-container">
            <?php include 'components/navbar.php'; ?>
        </div>
        <div class="univerces-bar sidebar">
            <?php include 'components/sidebar.php'; ?>
        </div>
        <div class="posts-section">
            <div class="feed-container">
                <?php include 'components/search-home.php'; ?>
                <?php include 'components/post-text-home.php'; ?>
                <?php include 'components/post-pic-home.php'; ?>
                <?php include 'components/post-link-home.php'; ?>
            </div>
        </div>
        <div class="notifications-bar notifications-sidebar">
            <?php include 'components/notifications.php'; ?>
        </div>
        <?php include 'components/uni-noti-resp.php'; ?>
    </div>
</body>


</html>
