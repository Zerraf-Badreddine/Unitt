<?php
require "../assets/db_cofiguration.php";
session_start();
$UserInfo = array(
    "FNAME" => NULL,
    "LNAME" => NULL,
    "CONTACT_EMAIL" => NULL,
    "PHONE_NUM" => NULL,
    "USER_ROLE" => NULL,
    "PROFILE_PIC" => NULL,
    "UNIVERSITY_NAME" => NULL,
    "FACEBOOKLINK" => NULL,
    "INSTAGRAMLINK" => NULL,
    "GITHUBLINK" => NULL,
    "LINKEDINLINK" => NULL,
    "OTHERLINK" => NULL
);

if (!isset($_GET["userid"])) {
    header("Location: ../homepage/homepage.php");
    exit;
} else {
    $isOwner = false;
    $isGuest = false;
    if (isset($_SESSION["USERID"])) {
        if ($_SESSION["USERID"] == $_GET["userid"]) {
            $isOwner = true;
        }
    }
    else{
        $isGuest = true;
    }
    $stmtUser = $conn->prepare("SELECT * FROM USER WHERE USERID = ?");
    $stmtUser->bind_param("i", $_GET["userid"]);
    $stmtUser->execute();
    $resultUser = $stmtUser->get_result();
    if ($resultUser->num_rows == 1) {
        $row = $resultUser->fetch_assoc();
        $UserInfo["USERID"] = $row["USERID"];
        $UserInfo["FNAME"] = $row["FNAME"];
        $UserInfo["LNAME"] = $row["LNAME"];
        $UserInfo["USER_ROLE"] = $row["USER_ROLE"];
        $UserInfo["BIO"] = $row["BIO"];
        // set university name
        $stmtUni = $conn->prepare("SELECT UNIVERSITY_NAME FROM UNIVERSITY WHERE UNIVERSITY_ID = ?");
        $stmtUni->bind_param("s", $row["UNIVERSITY_ID"]);
        $stmtUni->execute();
        $resultUni = $stmtUni->get_result();
        $rowUni = $resultUni->fetch_assoc();

        $UserInfo["UNIVERSITY_NAME"] = $rowUni["UNIVERSITY_NAME"];
        $UserInfo["CONTACT_EMAIL"] = $row["CONTACT_EMAIL"];
        $UserInfo["PHONE_NUM"] = $row["PHONE_NUM"];
        $UserInfo["PROFILE_PIC"] = $row["PROFILE_PIC"];
        $profilePicture = "data:image/jpeg;base64," . base64_encode($UserInfo["PROFILE_PIC"]);

        $userLinks = $conn->prepare("SELECT * FROM PROFILE_LINKS WHERE USER_ID = ?");
        $userLinks->bind_param("i", $_GET["userid"]);
        $userLinks->execute();
        $resultLINKS = $userLinks->get_result();
        // Iterate over the result to set the profile links
        while ($rowLink = $resultLINKS->fetch_assoc()) {
            switch ($rowLink["LINK_TYPE"]) {
                case "facebook":
                    $UserInfo["FACEBOOKLINK"] = $rowLink["LINK"];
                    break;
                case "instagram":
                    $UserInfo["INSTAGRAMLINK"] = $rowLink["LINK"];
                    break;
                case "github":
                    $UserInfo["GITHUBLINK"] = $rowLink["LINK"];
                    break;
                case "linkedIn":
                    $UserInfo["LINKEDINLINK"] = $rowLink["LINK"];
                    break;
                case "other":
                    $UserInfo["OTHERLINK"] = $rowLink["LINK"];
                    break;
            }
        }
    }
    else{
        header("Location: ../homepage/homepage.php");
        exit;
    }

    //report user
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["userReport"]) && isset($_POST["reason"])){
            $stmtReport = $conn->prepare("INSERT INTO REPORT (Type , Reason , ReportedUserID , Reporter , ReportTime) VALUES (? , ? , ? , ? , ?)");
            $reportType = "User";
            $currentDate = date("Y-m-d H:i:s");
            $stmtReport->bind_param("ssiis" , $reportType , $_POST["reason"] ,  $_GET["userid"] , $_SESSION["USERID"] , $currentDate);
            $stmtReport->execute();
            // Redirect to the same page to prevent resubmission
            header("Location: " . $_SERVER["PHP_SELF"] . "?userid=" . $_GET["userid"]);
            exit;
        }
    }
}

?>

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
    <div class="popup-overlay" id="loginPopup">
        <div class="popup">
            <p>You need to log in to perform this action. Would you like to log in or continue as a guest?</p>
            <button class="login-btn" onclick="redirectToLogin()">Log In</button>
            <button class="guest-btn" onclick="closePopup()">Continue as Guest</button>
        </div>
    </div>
    <style>
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup {
            background: var(--color-light-dark);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }

        .popup button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .popup .login-btn {
            background: var(--color-second);
            color: white;
        }

        .popup .guest-btn {
            background: #6c757d;
            color: white;
        }
    </style>
    <header>
        <?php include '../components/navbar.php' ?>
    </header>
    <div class="container">
        <div class="profile-info">
            <img src="<?php echo $profilePicture; ?>" alt="profile-pic" id="profile-pic" />
            <div class="info-section">
                <div class="user-name">
                    <div class="name-container">
                        <?php echo $UserInfo["FNAME"] . " " . $UserInfo["LNAME"] ?>
                        <?php 
                        if(!$isGuest){
                        if ($isOwner) { ?>
                            <a href="editProfile.php<?php echo "?userid=" . $UserInfo["USERID"] ?>">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        <?php } else { ?>
                            <div class="menu-wrapper">
                                <i class="fa-solid fa-ellipsis-vertical three-dots-btn"></i>
                                <div class="menu-popup">
                                    <button class="menu-item report-user"><i class="fa-solid fa-triangle-exclamation"></i>
                                        Report</button>
                                    <button class="menu-item share-profile"><i class="fa-solid fa-link"></i> Share</button>
                                </div>
                            </div>
                        <?php }
                        }
                        ?>
                    </div>
                    <div class="role">(<?php echo $UserInfo["USER_ROLE"] ?>)</div>
                </div>
                <p class="bio">
                    <?php echo isset($UserInfo["BIO"]) ? $UserInfo["BIO"] : "" ?>
                </p>
                <div class="lib title">
                    <a href="library/library.php<?php echo "?userid=" . $UserInfo["USERID"] ?>">
                        <i class="fa-solid fa-book-open"></i> <?php echo $isOwner ? "My" : "" ?> Library
                    </a>
                </div>
                <?php if (isset($UserInfo["FACEBOOKLINK"]) || isset($UserInfo["INSTAGRAMLINK"]) || isset($UserInfo["LINKEDINLINK"]) || isset($UserInfo["GITHUBLINK"]) || isset($UserInfo["OTHERLINK"])) { ?>
                    <div class="title">Links:</div>
                <?php } ?>
                <ul class="ul-style">
                    <?php if (isset($UserInfo["FACEBOOKLINK"])) { ?>
                        <li><a href="<?php echo $UserInfo["FACEBOOKLINK"] ?>" target="_blank"> <i
                                    class="fa-brands fa-facebook"></i>Facebook</a>
                        </li>
                    <?php } ?>
                    <?php if (isset($UserInfo["INSTAGRAMLINK"])) { ?>
                        <li><a href="<?php echo $UserInfo["INSTAGRAMLINK"] ?>" target="_blank"> <i
                                    class="fa-brands fa-instagram"></i>Instagram</a>
                        </li>
                    <?php } ?>
                    <?php if (isset($UserInfo["LINKEDINLINK"])) { ?>
                        <li><a href="<?php echo $UserInfo["LINKEDINLINK"] ?>" target="_blank"> <i
                                    class="fa-brands fa-linkedin"></i>linkedIn</a>
                        </li>
                    <?php } ?>
                    <?php if (isset($UserInfo["GITHUBLINK"])) { ?>
                        <li><a href="<?php echo $UserInfo["GITHUBLINK"] ?>" target="_blank"> <i
                                    class="fa-brands fa-github"></i>GitHub</a>
                        </li>
                    <?php } ?>
                    <?php if (isset($UserInfo["OTHERLINK"])) { ?>
                        <li><a href="<?php echo $UserInfo["OTHERLINK"] ?>" target="_blank"> <i
                                    class="fa-solid fa-link"></i></i>Other</a>
                        </li>
                    <?php } ?>
                </ul>
                <?php if (isset($UserInfo["PHONE_NUM"]) || isset($UserInfo["CONTACT_EMAIL"])) { ?>
                    <div class="title">Contact:</div>
                <?php } ?>
                <ul class="ul-style">
                    <?php if (isset($UserInfo["PHONE_NUM"])) { ?>
                        <li> <i class="fa-solid fa-phone"></i></i><?php echo $UserInfo["PHONE_NUM"] ?>
                        </li>
                    <?php } ?>
                    <?php if (isset($UserInfo["CONTACT_EMAIL"])) { ?>
                        <li> <i class="fa-regular fa-envelope"></i></i><?php echo $UserInfo["CONTACT_EMAIL"] ?>
                        </li>
                    <?php } ?>
                </ul>
                <div class="title">University:</div>
                <div class="Uni-name"><i class="fa-solid fa-school"></i><?php echo $UserInfo["UNIVERSITY_NAME"] ?></div>
            </div>
            <?php if ($isOwner) { ?>
                <div class="log-out title">
                    <a href="logout.php">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Log out
                    </a>
                </div>
            <?php } ?>
        </div>
        <div class="activity">
            <div class="feed-container">
                <?php include '../../private/fetch-posts-user.php' ?>
            </div>
        </div>
        <?php if (!$isOwner) { ?>
            <div id="reportModalUser" class="modal report-user" style="display: none;">
                        <div class="modal-content">
                            <span class="close-btn" onclick="closeReportModal()">&times;</span>
                            <h2>Report User</h2>
                            <form action="" method="POST">
                                <input type="hidden" name="userReport">
                                <label for="reason">Reason:</label>
                                <textarea name="reason" id="reason" rows="4" required></textarea>
                                <button type="submit">Submit Report</button>
                            </form>
                        </div>
                    </div>
        <?php } ?>
    </div>

    <?php include '../components/footer.php' ?>
</body>
<script src="../assets/js/profile.js"></script>
<script src="../assets/js/user_post.js"></script>
<?php if (isset($_SESSION['USERID'])) {
    echo '<script src="../assets/js/voting.js"></script>';
    echo '<script src="../assets/js/post-edit.js"></script>';
} ?>
<script src="../assets/js/report-post.js"></script>
<script src="../assets/js/scroll-image-home.js"></script>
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
</script>

<!--script for deleting posts-->
<script>
    function deletePost(post_id) {
        if (confirm("Are you sure you want to delete this post?")) {
            const postData = new FormData();
            postData.append('post_id', post_id);
            postData.append('user_id', <?php echo $logged_in_user_id; ?>);

            fetch('../../private/delete-post.php', {
                method: 'POST',
                body: postData
            })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    window.location.reload();
                })
                .catch(error => {
                    alert('Error deleting post: ' + error);
                });
        }
    }
</script>
<!--script for editing posts-->
</html>
