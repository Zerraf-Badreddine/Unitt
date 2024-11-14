<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../assets/css/login.css" />
    <link rel="stylesheet" href="../assets/css/generalStyle.css" />
    <title>login</title>
</head>

<body>

    <body>
        <div class="container">
            <div class="forms-container">
                <div class="signin-signup">
                    <form action="#" class="sign-in-form">
                        <h2 class="title">Login</h2>
                        <div class="input-field">
                            <input type="text" placeholder="">
                            <label><i class="fa-solid fa-envelope"></i> email</label>
                        </div>
                        <div class="input-field forget">
                            <input type="password" placeholder="">
                            <label><i class="fa-solid fa-lock"></i> passowrd</label>
                            <div><a href="forgetPassword/forgetPassword.php">forget password?</a></div>
                        </div>
                        <div class="invalid-in">Invalid password or email</div>
                        <input type="submit" value="Login" id="open" class="btn solid" />
                    </form>
                    <form action="#" class="sign-up-form">
                        <br>
                        <br>
                        <h2 class="title">Sign Up</h2>
                        <div class="name">
                            <div class="checking">
                                <div class="input-field">
                                    <input type="text" placeholder="">
                                    <label><i class="fa-solid fa-user"></i> first name</label>
                                </div>
                                <p>invalid name</p>
                            </div>
                            <div class="checking">
                                <div class="input-field">
                                    <input type="text" placeholder="">
                                    <label><i class="fa-solid fa-user"></i> last name</label>
                                </div>
                                <p>invalid name</p>
                            </div>
                        </div>
                        <div class="checking">
                            <div class="input-field educational-email">
                                <input type="email" placeholder="">
                                <label><i class="fa-solid fa-envelope"></i> email</label>
                                <div>Don't have educational email? <span>Contact Us</span></div>
                            </div>
                            <p>invalid email</p>
                        </div>
                        <div class="input-field">
                            <input type="text" placeholder="" required>
                            <label><i class="fa-solid fa-lock"></i> University name</label>
                        </div>
                        <div class="checking">
                            <div class="input-field">
                                <input type="password" placeholder="">
                                <label><i class="fa-solid fa-lock"></i> password</label>
                            </div>
                            <p>invalid password</p>
                        </div>
                        <div class="user-type">
                            <div class="input-field">
                                <input type="radio" name="userType" value="Teacher" id="Teacher">
                                <label for="Teacher">Teacher</label>
                            </div>
                            <div class="input-field">
                                <input type="radio" name="userType" value="Student" id="Student">
                                <label for="Student">Student</label>
                            </div>
                        </div>
                        <input type="submit" value="Sign Up" id="open" class="btn solid" />
                    </form>
                </div>
            </div>

            <div class="panels-container">
                <div class="panel left-panel">
                    <div class="content">
                        <h3>Don't have account</h3>
                        <p>join us to Unitt, a pawerful education platform</p>
                        <button class="btn transparent" id="sign-up-btn">
                            Sign Up
                        </button>
                    </div>
                    <img src="../assets/img/loginPic.png" class="image" alt="" />
                </div>
                <div class="panel right-panel">
                    <div class="content">
                        <h3>Already have account?</h3>
                        <p>
                            welcome back to our educational platform "Unitt"
                        </p>
                        <button class="btn transparent" id="sign-in-btn">
                            Login
                        </button>
                    </div>
                    <img src="../assets/img/loginPic.png" class="image" alt="" />
                </div>
            </div>
        </div>
        <script src="../assets/js/login.js"></script>
    </body>
</body>

</html>