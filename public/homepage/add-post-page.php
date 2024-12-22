<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/general-homepage.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/generalStyle.css">
    <link rel="stylesheet" href="../assets/css/homepage.css">
    <link rel="stylesheet" href="../assets/css/uni-noti-resp.css">
    <link rel="stylesheet" href="../assets/css/posts-general-homepage.css">
    <link rel="stylesheet" href="../assets/css/sidebar-styles.css">
    <link rel="stylesheet" href="../assets/css/notifications-styles.css">
    <link rel="stylesheet" href="../assets/css/add-post-styles.css">

    <script src="https://kit.fontawesome.com/206b034fad.js" crossorigin="anonymous"></script>
</head>
<title>Add Post</title>

<body>

    <div class="container">
        <div class="header-section">
            <?php include '../components/navbar.php'; ?>
        </div>
        <div class="univerces-bar sidebar">
            <?php include '../components/sidebar.php'; ?>
        </div>
        <div class="posts-section">
            <div class="feed-container">
                <?php include '../components/add-post.php'; ?>
            </div>
        </div>
        <div class="notifications-bar notifications-sidebar">
            <?php include '../components/notifications.php'; ?>
        </div>
        <?php include '../components/uni-noti-resp.php'; ?>
    </div>
    <script src="../assets/js/create_post.js"></script>
    <script src="../assets/js/input_val_post.js"></script>
    <script src="../assets/js/image-select-post.js"></script>
    <script src="../assets/js/tags.js"></script>
</body>


</html>
