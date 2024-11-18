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
                    <div>
                        <div class="checking">
                            <div class="input-field">
                                <input type="text" id="FName" value="previous first name" placeholder="" />
                                <label>First Name</label>
                            </div>
                            <p class="error-message">Invalid first name</p>
                        </div>
                    </div>
                    <div>
                        <div class="checking">
                            <div class="input-field">
                                <input type="text" id="LName" value="previous last name" placeholder="" />
                                <label>Last Name</label>
                            </div>
                            <p class="error-message">Invalid last name</p>
                        </div>
                    </div>
                </div>
                <textarea name="bio" id="bio" maxlength="400">previous bio</textarea>
                <div class="char-counter">400 characters remaining</div>

                <div class="title">Links:</div>
                <div class="links">
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="facebook" placeholder="" />
                            <label><i class="fa-brands fa-facebook"></i><span>facebook</span></label>
                        </div>
                        <p class="error-message">Invalid Facebook URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="instagram" placeholder="" />
                            <label><i class="fa-brands fa-instagram"></i><span>instagram</span></label>
                        </div>
                        <p class="error-message">Invalid Instagram URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="Github" placeholder="" />
                            <label><i class="fa-brands fa-github"></i><span>Github</span></label>
                        </div>
                        <p class="error-message">Invalid Github URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="LinkedIn" placeholder="" />
                            <label><i class="fa-brands fa-linkedin"></i><span>LinkedIn</span></label>
                        </div>
                        <p class="error-message">Invalid LinkedIn URL</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="url" name="Other" placeholder="" />
                            <label><i class="fa-solid fa-link"></i><span>Other</span></label>
                        </div>
                        <p class="error-message">Invalid URL</p>
                    </div>
                </div>

                <div class="title">Contact:</div>
                <div class="contact">
                    <div class="checking">
                        <div class="input-field">
                            <input type="email" name="email" placeholder="" />
                            <label><i class="fa-solid fa-envelope"></i><span>Email</span></label>
                        </div>
                        <p class="error-message">Invalid email address</p>
                    </div>
                    <div class="checking">
                        <div class="input-field">
                            <input type="number" name="phoneNumber" placeholder="" />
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