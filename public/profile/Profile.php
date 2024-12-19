<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/profile.css" />
    <link rel="stylesheet" href="../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../assets/css/post-styles.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/username_hover.css">
    <link rel="stylesheet" href="../assets/css/general-homepage.css">
    <link rel="stylesheet" href="../assets/css/user_post.css">
    <link rel="stylesheet" href="../assets/css/footer.css">


    <script defer src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>
</head>

<body>
    <header>
        <?php include '../components/navbar.php'?>
    </header>
    <div class="container">
        <div class="profile-info">
            <img src="../assets/img/profilePic.jfif" alt="profile-pic" id="profile-pic" />
            <div class="info-section">
                <div class="user-name">
                    Kerai Yassine
                    <a href="editProfile.php">
                        <i class="fa-solid fa-pen-to-square"></i></a>
                </div>
                <p class="bio">
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Expedita
                    obcaecati laudantium nam, ad temporibus illum, veritatis non
                    inventore voluptates itaque minima blanditiis.
                </p>
                <div class="lib title">
                    <a href="library/library.php">
                        <i class="fa-solid fa-book-open"></i> My library
                    </a>
                </div>
                <div class="title">Links:</div>
                <ul class="ul-style">
                    <li><i class="fa-brands fa-facebook"></i>Facebook</li>
                    <li><i class="fa-brands fa-instagram"></i>Instagram</li>
                    <li><i class="fa-brands fa-github"></i>Github</li>
                    <li><i class="fa-brands fa-linkedin"></i>LinkedIn</li>
                    <li><i class="fa-solid fa-link"></i>Other link</li>
                    <li><i class="fa-solid fa-link"></i>Other link</li>
                </ul>
                <div class="title">Contact:</div>
                <ul class="ul-style">
                    <li><i class="fa-solid fa-phone"></i>0558904463</li>
                    <li><i class="fa-regular fa-envelope"></i>testemail@gmail.com</li>
                </ul>
                <div class="title">University:</div>
                <div class="Uni-name"><i class="fa-solid fa-school"></i>Ensia</div>
            </div>
        </div>
        <div class="activity">
            <div class="feed-container">
                <?php include '../components/user_post.php'?>
                <?php include '../components/user_post.php'?>
                <?php include '../components/user_post.php'?>
            </div>
        </div>
    </div>

    <?php include '../components/footer.php'?>
</body>
<script src="../assets/js/username_hover.js"></script>
<script src="../assets/js/user_post.js"></script>
<script src="../assets/js/voting.js"></script>


</html>