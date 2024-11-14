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
                    <img src="../assets/img/profilePic.jfif" alt="profile-pic" id="profile-pic" />
                    <i class="fa-solid fa-camera"></i>
                </div>
            </div>
            <div class="form">
                <div class="name">
                    <input type="text" id="FName" value="previous first name" placeholder="" />
                    <input type="text" id="LName" value="previous last name" placeholder="" />
                </div>
                <textarea name="bio" id="bio" maxlength="400">previous bio</textarea>
                <div class="char-counter">400 characters remaining</div>
                <div class="title">Links:</div>
                <div class="links">
                    <div>
                        <input type="url" name="facebook" placeholder="" />
                        <label>
                            <i class="fa-brands fa-facebook"></i>
                            <span>facebook</span>
                        </label>
                    </div>
                    <div>
                        <input type="url" name="instagram" placeholder="" />
                        <label>
                            <i class="fa-brands fa-instagram"></i>
                            <span>instagram</span>
                        </label>
                    </div>
                    <div>
                        <input type="url" name="Github" placeholder="" />
                        <label><i class="fa-brands fa-github"></i> <span>Github</span></label>
                    </div>
                    <div>
                        <input type="url" name="LinkedIn" placeholder="" />
                        <label><i class="fa-brands fa-linkedin"></i> <span>LinkedIn</span>
                        </label>
                    </div>
                    <div>
                        <input type="url" name="Other" placeholder="" />
                        <label><i class="fa-solid fa-link"></i> <span>Other</span></label>
                    </div>
                    <div>
                        <input type="url" name="Other" placeholder="" />
                        <label><i class="fa-solid fa-link"></i> <span>Other</span></label>
                    </div>
                </div>
                <div class="title">Contact:</div>
                <div class="contact">
                    <div>
                        <input type="email" name="email" placeholder="" />
                        <label><i class="fa-solid fa-phone"></i> <span>Email</span></label>
                    </div>
                    <div>
                        <input type="number" name="phoneNumber" placeholder="" />
                        <label><i class="fa-regular fa-envelope"></i><span> Phone Number</span></label>
                    </div>
                </div>
                <div class="btns">
                    <a href="profile.php"> <input type="button" value="cancel" /></a>
                    <input type="submit" name="save" value="Save" />
                </div>
            </div>
        </form>
    </div>

    <script defer src="../assets/js/editProfile.js"></script>
    <script defer src="../assets/js/customTextArea.js"></script>
</body>

</html>