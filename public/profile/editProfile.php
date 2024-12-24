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
    "OTHERLINK" => NULL);

if(!isset($_GET["userid"] , $_SESSION["USERID"]) ){
    header("Location: ../index.php");
    exit;
}
else{

        if($_SESSION["USERID"] != $_GET["userid"]){
            header("Location: ../index.php");
            exit;
        }
        $stmtUser = $conn->prepare("SELECT * FROM USER WHERE USERID = ?");
        $stmtUser->bind_param("i", $_GET["userid"]);
        $stmtUser->execute();
        $resultUser = $stmtUser->get_result();
        if($resultUser->num_rows == 1){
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
            $profilePic = "data:image/jpeg;base64," . base64_encode($UserInfo["PROFILE_PIC"]);
        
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
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../assets/css/editProfile.css" />
    <link rel="stylesheet" href="../assets/css/customTextArea.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>
    <title>Edit Profile</title>
</head>

<body>
    <header>
        <?php include '../components/navbar.php'?>
    </header>
    <div class="container">
        <form action="">
            <div class="pic">
                <input type="file" id="changePic" />

                <div class="pic-container">
                    <img src="<?php echo $profilePic; ?>" alt="profile-pic" id="profile-pic" />
                    <i class="fa-solid fa-camera"></i>
                </div>
            </div>
            <div class="form">
                <div class="name">
                    <div>
                        <div class="checking">
                            <div class="input-field">
                                <input type="text" id="FName" value="<?php echo $UserInfo["FNAME"]?>" placeholder="" />
                                <label>First Name</label>
                            </div>
                            <p class="error-message">Invalid first name</p>
                        </div>
                    </div>
                    <div>
                        <div class="checking">
                            <div class="input-field">
                                <input type="text" id="LName" value="<?php echo $UserInfo["LNAME"]?>" placeholder="" />
                                <label>Last Name</label>
                            </div>
                            <p class="error-message">Invalid last name</p>
                        </div>
                    </div>
                </div>
                <textarea name="bio" id="bio"
                    maxlength="500"><?php echo isset($UserInfo["BIO"])? $UserInfo["BIO"] : ""?></textarea>
                <div class="char-counter">500 characters remaining</div>

                <div class="title">Links:</div>
                <div class="links">
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="facebook" placeholder=""
                                value="<?php echo isset($UserInfo["FACEBOOKLINK"]) ? $UserInfo["FACEBOOKLINK"] : ""?>" />
                            <label><i class="fa-brands fa-facebook"></i><span>facebook</span></label>
                        </div>
                        <p class="error-message">Invalid Facebook URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="instagram" placeholder=""
                                value="<?php echo isset($UserInfo["INSTAGRAMLINK"]) ? $UserInfo["INSTAGRAMLINK"] : ""?>" />
                            <label><i class="fa-brands fa-instagram"></i><span>instagram</span></label>
                        </div>
                        <p class="error-message">Invalid Instagram URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="Github" placeholder=""
                                value="<?php echo isset($UserInfo["GITHUBLINK"]) ? $UserInfo["GITHUBLINK"] : ""?>" />
                            <label><i class="fa-brands fa-github"></i><span>Github</span></label>
                        </div>
                        <p class="error-message">Invalid Github URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="LinkedIn" placeholder=""
                                value="<?php echo isset($UserInfo["LINKEDINLINK"]) ? $UserInfo["FACEBOOKLINK"] : ""?>" />
                            <label><i class="fa-brands fa-linkedin"></i><span>LinkedIn</span></label>
                        </div>
                        <p class="error-message">Invalid LinkedIn URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="Other" placeholder=""
                                value="<?php echo isset($UserInfo["OTHERLINK"]) ? $UserInfo["OTHERLINK"] : ""?>" />
                            <label><i class="fa-solid fa-link"></i><span>Other</span></label>
                        </div>
                        <p class="error-message">Invalid URL</p>
                    </div>
                </div>

                <div class="title">Contact:</div>
                <div class="contact">
                    <div class="checking">
                        <div class="input-field">
                            <input type="email" name="email" placeholder=""
                                value="<?php echo isset($UserInfo["CONTACT_EMAIL"]) ? $UserInfo["CONTACT_EMAIL"] : ""?>" />
                            <label><i class="fa-solid fa-envelope"></i><span>Email</span></label>
                        </div>
                        <p class="error-message">Invalid email address</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="number" name="phoneNumber" placeholder=""
                                value="<?php echo isset($UserInfo["PHONE_NUM"]) ? $UserInfo["PHONE_NUM"] : ""?>" />
                            <label><i class="fa-solid fa-phone"></i><span>Phone Number</span></label>
                        </div>
                        <p class="error-message">Invalid phone number</p>
                    </div>
                </div>

                <div class="buttons">
                    <a href="profile.php"><input type="button" value="cancel" /></a>
                    <input type="submit" name="save" value="Save" />
                </div>
            </div>
        </form>
    </div>
    <script defer src="../assets/js/editProfile.js"></script>
    <script defer src="../assets/js/customTextArea.js"></script>
</body>

</html>