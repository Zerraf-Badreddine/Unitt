<?php
session_start();
require_once './conn.php';
function validateForm($username, $password)
{
  if (trim($username) === '' || trim($password) === '') {
    return "Please fill in all fields.";
  }

  if (!preg_match('/^[a-zA-Z0-9]{5,20}$/', $username)) {
    return "Please enter a valid username.";
  }

  if (!preg_match('/^[a-zA-Z0-9!@#$%^&*]{6,20}$/', $password)) {
    return "Please enter a valid password.";
  }

  return null;
}

$error = null;
$success = null;

// Check if the user is already logged in
if (isset($_SESSION['username'])) {
  // Validate session duration (7 days)
  if (time() - $_SESSION['login_time'] < 604800) {
    header("Location: main");
    exit();
  } else {
    // Session expired, clear session data
    $_SESSION = [];
    session_destroy();
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  $error = validateForm($username, $password);
  if (!$error) {
    $conn = getDbConnection();
    if ($conn) {
      try {
        // Check if the username exists in the database
        $stmt = $conn->prepare("SELECT password, privilege, userid, IS_DEL_BAN FROM USER WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
          $user = $stmt->fetch(PDO::FETCH_ASSOC);

          // Check if the account is deleted
          if ($user['IS_DEL_BAN'] == 1) {
            $error = "Invalid username or password.";
          }
          // Check if the account is banned
          elseif ($user['IS_DEL_BAN'] == 2) {
            // Fetch the ban end date and reason
            $stmtBan = $conn->prepare("SELECT note, ban_end_date FROM banned_users WHERE USER = :userid");
            $stmtBan->bindParam(':userid', $user['userid']);
            $stmtBan->execute();
            $banInfo = $stmtBan->fetch(PDO::FETCH_ASSOC);

            if ($banInfo) {
              $banEnd = $banInfo['ban_end_date'] ? " until " . date("Y-m-d H:i:s", strtotime($banInfo['ban_end_date'])) : " permanently";
              $error = "Your account is banned" . $banEnd . ". Reason: " . htmlspecialchars($banInfo['note']);
            } else {
              $error = "Your account is banned.";
            }
          }
          // Verify the password and privilege level
          elseif (password_verify($password, $user['password'])) {
            if ($user['privilege'] > 0) {
              $_SESSION['username'] = $username;
              $_SESSION['privilege'] = $user['privilege'];
              $_SESSION['user_id'] = $user['userid'];
              $_SESSION['login_time'] = time();
              $success = "Login successful";
              header("refresh:2;url=main");
            } else {
              // If user is not an admin, show generic error message
              $error = "Invalid username or password.";
            }
          } else {
            $error = "Invalid username or password.";
          }
        } else {
          $error = "Invalid username or password.";
        }
      } catch (PDOException $e) {
        $error = "An error occurred. Please try again later.";
      }
    } else {
      $error = "An error occurred. Please try again later.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Login Page</title>
  <link rel="shortcut icon" href="assets/img/icon/favicon.ico" type="image/x-icon" />
  <link rel="stylesheet" href="assets/css/general.css" />
  <link rel="stylesheet" href="assets/css/login.css" />
</head>

<body>

  <div id="js-alert" class="txt alert danger">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span id="js-alert-msg"></span>
  </div>

  <div id="php-alert" class="txt alert danger <?= isset($error) ? 'show' : ''; ?>">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span><?= htmlspecialchars($error ?? ''); ?></span>
  </div>

  <div id="php-alert" class="txt alert success <?= isset($success) ? 'show' : ''; ?>">
    <i class="fa-solid fa-check"></i>
    <span><?= htmlspecialchars($success ?? ''); ?></span>
  </div>

  <form class="login-form" method="post" action="index.php">
    <div class="txt title">Login</div>
    <div class="inputs">

      <div class="user-div">
        <input class="input username" type="text" placeholder="Enter Your Username" name="username" id="user-name"
          value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>" />
        <i class="fa-solid fa-user"></i>
      </div>

      <div class="pass-div">
        <input class="input password" type="password" placeholder="Enter Your Password" name="password"
          id="user-pass" />
        <i class="fa-solid fa-lock"></i>
        <i id="eye" class="fa-solid"></i>
      </div>

      <div class="buttons">
        <button class="button submit" type="submit">Login</button>
        <button class="button reset" type="reset">Reset</button>
      </div>
    </div>
  </form>
  <script src="assets/js/login.js"></script>
</body>

</html>