<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../../assets/css/forgetPassword.css" />
    <title>Forget Paasword</title>
</head>

<body>
    <form action="#">
        <div class="form">
            <div class="title">Reset Password</div>
            <p>Enter your Email address and we will send you instructions to reset your password</p>
            <div class="input-field">
                <input type="email" placeholder="" required>
                <label><i class="fa-solid fa-envelope"></i> email</label>
            </div>
            <input type="submit" value="send Link" class="btn solid" />
            <a href="../SignInUp.php">
                <p id="back">back to login page</p>
            </a>
        </div>
    </form>
    <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>

</body>

</html>