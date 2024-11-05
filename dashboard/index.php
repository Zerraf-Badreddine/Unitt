<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dshboard Login Page</title>
  <link rel="shortcut icon" href="assets/img/icon/favicon.ico" type="image/x-icon" />
  <link rel="stylesheet" href="assets/css/general.css" />
  <link rel="stylesheet" href="assets/css/login.css" />
</head>

<body>
  <div class="txt alert danger">
    invalid username or password
    <i class="fa-solid fa-triangle-exclamation"></i>
  </div>
  <form class="login-form" method="post">
    <div class="txt title">Login</div>
    <div class="inputs">
      <div class="user-div">
        <input class="input username" type="text" placeholder="Enter Your Username" name="username" id="user-name" />
        <i class="fa-solid fa-user"></i>
      </div>
      <div class="pass-div">
        <input class="input password" type="password" placeholder="Enter Your Password" name="password"
          id="user-pass" />
        <i class="fa-solid fa-lock"></i>
        <i id="eye" class="fa-solid"></i>
      </div>
      <!-- google captcha -->
      <div class="buttons">
        <button class="button submit" type="submit">login</button>
        <button class="button reset" type="reset">reset</button>
      </div>
      <a class="txt forgot">Forgot login information?</a>
    </div>
  </form>
  <script src="assets/js/login.js"></script>
</body>

</html>