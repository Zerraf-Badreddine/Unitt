<?php 
include '../../private/db_connection.php';
session_start(); ?>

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
    <link rel="stylesheet" href="../assets/css/uni-noti-resp.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/post-styles.css">
    <link rel="stylesheet" href="../assets/css/user_post.css">
    <link rel="icon" href="../assets/img/unitt_logo_white.png">
    <script src="https://kit.fontawesome.com/206b034fad.js" crossorigin="anonymous"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <title>Homepage</title>
</head>

<body>
    <div class="popup-overlay" id="loginPopup">
        <div class="popup">
            <p>You need to log in to perform this action. Would you like to log in or continue as a guest?</p>
            <button class="login-btn" onclick="redirectToLogin()">Log In</button>
            <button class="guest-btn" onclick="closePopup()">Continue as Guest</button>
        </div>
    </div>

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
                <div class="posts-container">
                    <?php include '../../private/show-posts.php'; ?>
                </div>
            </div>
        </div>
        <?php include '../components/uni-noti-resp.php'; ?>
    </div>
    <script src="../assets/js/homeSearch.js"></script>
    <script src="../assets/js/username_hover.js"></script>
    <script src="../assets/js/user_post.js"></script>
    <script src="../assets/js/scroll-image-home.js"></script>
    <script src="../assets/js/posts-filtering.js"></script>
    <?php if (isset($_SESSION['USERID'])) {
        echo '<script src="../assets/js/voting.js"></script>';
        echo '<script src="../assets/js/report-post.js"></script>';
    }
    ?>

    <script>
        function checkLogin(event) {
            <?php if (!isset($_SESSION['USERID'])) { ?>
                event.preventDefault();
                event.stopPropagation();
                document.getElementById('loginPopup').style.display = 'flex';
                return false;
            <?php } ?>
            return true;
        }

        function redirectToLogin() {
            window.location.href = '../auth/SignInUp.php';
        }

        function closePopup() {
            document.getElementById('loginPopup').style.display = 'none';
        }

        document.querySelectorAll('.vote-btn, .create-post-btn, .menu-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                if (!checkLogin(e)) {
                    e.preventDefault();
                }
            });
        });

        document.addEventListener('click', function () {
            document.querySelectorAll('.menu-popup').forEach(popup => {
                popup.style.display = 'none';
            });
        });
        
    </script>
</body>

</html>
