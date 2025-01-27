<?php 
require '../../private/db_connection.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/Unitt/config.php';
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(PRIVATE_PATH);
$dotenv->load();
function sendEmail($recipient, $subject, $htmlContent)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME']; // Replace with environment variables for security
        $mail->Password = $_ENV['MAIL_PASSWORD'];       // Replace with environment variables for security
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('no-reply@unitt.edu', 'UNITT');
        $mail->addAddress($recipient);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlContent;

        $mail->send();
        error_log("Email sent successfully to $recipient");
    } catch (Exception $e) {
        error_log("Failed to send email: " . $mail->ErrorInfo);
    }
}


//redirect the user to the homepage if it is already login
if(isset($_SESSION['USERID'])){
    header("Location: ../homepage/homepage.php");
    exit;
}

//get the user data if he remember his login in period of 30days
if (!isset($_SESSION['USERID']) && isset($_COOKIE['rememberMe'])) {
    $cookieData = json_decode(base64_decode($_COOKIE['rememberMe']), true);
    if (isset($cookieData['USERID'], $cookieData['REGISTER_EMAIL'])) {
        $stmt = $conn->prepare("SELECT * FROM USER WHERE USERID = ? AND REGISTER_EMAIL = ?");
        $stmt->bind_param("is", $cookieData['USERID'], $cookieData['REGISTER_EMAIL']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['USERID'] = $user['USERID'];
            $_SESSION['FNAME'] = $user['FNAME'];
            $_SESSION['LNAME'] = $user['LNAME'];
            $_SESSION['REGISTER_EMAIL'] = $user['REGISTER_EMAIL'];
            $_SESSION['USER_ROLE'] = $user['USER_ROLE'];
        }
    }
}


ob_start();
function isValidUser()
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["FName"], $_POST["LName"], $_POST["email"], $_POST["Password"], $_POST["userType"])) {
    $FName = $_POST["FName"];
    $LName = $_POST["LName"];
    $email = $_POST["email"];
    $University = $_POST["University"];
    $Password = $_POST["Password"];
    $userType = strtolower($_POST["userType"]); 

    // Validate first and last names
    if (!preg_match("/^[a-zA-Z]+$/", $FName) || !preg_match("/^[a-zA-Z]+$/", $LName)) {
        return false;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    // Validate university name
    if (empty($University)) {
        return false;
    }

    // Validate user type
    if ($userType !== "student" && $userType !== "teacher") {
        return false;
    }

    // Validate password (at least 8 chars, one uppercase, one number, one special char)
    if (!preg_match("/.{8,}/", $Password)) {
        return false;
    }

    return true; 
}
}
}
$isActive = true;
$isBanned = false;
$isCorrectUeser = true;
if(isset($_SESSION['IS_ACTIVE'])){
    if($_SESSION['IS_ACTIVE'] == false){
        $isActive = false;
    }else{
        $isActive = true;
    }
}
// validate login form
if (isset($_POST["loginEmail"] , $_POST["loginPassword"])){
    $stmtUser = $conn->prepare("SELECT * FROM USER WHERE REGISTER_EMAIL = ?");
    $stmtUser->bind_param("s", $_POST["loginEmail"]);
    $stmtUser->execute();
    $resultUser = $stmtUser->get_result();
    if($resultUser->num_rows == 1){
        $row = $resultUser->fetch_assoc();
        if($row["ISACTIVE"] == '1' && $row["IS_DEL_BAN"] == '0'){
        if (password_verify($_POST["loginPassword"], $row["PASSWORD"])) {                                                                
        $_SESSION["USERID"] = $row["USERID"];
        $_SESSION["FNAME"] = $row["FNAME"];
        $_SESSION["LNAME"] = $row["LNAME"];
        $_SESSION["REGISTER_EMAIL"] = $row["REGISTER_EMAIL"];
        $_SESSION["USER_ROLE"] = $row["USER_ROLE"];
        //remember the user information using cookies if the remember me is checked
        if (isset($_POST['rememberMe']) && $_POST['rememberMe'] === 'on') {
            $cookieValue = base64_encode(json_encode([
                'USERID' => $row['USERID'],
                'REGISTER_EMAIL' => $row['REGISTER_EMAIL'],
            ]));
            setcookie('rememberMe', $cookieValue, time() + (30 * 24 * 60 * 60), "/"); // Valid for 30 days
        }
        
        header("Location: ../homepage/homepage.php");
        exit;
        }
        else{
            $isCorrectUeser = false;
        }
       }
    else{
        if($row["ISACTIVE"] == '1'){
            $_SESSION['IS_ACTIVE'] == true;
            }
        if($row["ISACTIVE"] == '0' and $_SESSION['IS_ACTIVE'] == false){
            $isActive = false;
        }
        if($row["IS_DEL_BAN"] == '2'){
            $isBanned = true;
        }
        if($row["IS_DEL_BAN"] == '1'){
            $isCorrectUeser = false;
        }
    }
    }
    else{
        $isCorrectUeser = false;
    }
}

$isEmailTaken = false;

// validate sign up form
if(isValidUser() && $conn){
    $email = $_POST["email"];

    $stmtEmail = $conn->prepare("SELECT * FROM USER WHERE REGISTER_EMAIL = ?");
    $stmtEmail->bind_param("s" , $email);
    $stmtEmail->execute();
    if($stmtEmail->get_result()->num_rows == 1){
        $isEmailTaken = true;
    }
    else{
    $isEmailTaken = false;
    $FName = $_POST["FName"];
    $LName = $_POST["LName"];  
    $University = $_POST["University"];
    $Password = password_hash($_POST["Password"], PASSWORD_DEFAULT); // Hash the password
    $userType = strtolower($_POST["userType"]);
    $defaultPic = file_get_contents("../assets/img/default_user.jpg"); // Read the default image as binary data


    // Get the university ID
    $stmtUni = $conn->prepare("SELECT UNIVERSITY_ID FROM UNIVERSITY WHERE UNIVERSITY_NAME = ?");
    $stmtUni->bind_param("s", $University);
    $stmtUni->execute();
    $resultUni = $stmtUni->get_result();
    $row = $resultUni->fetch_assoc();
    $universID = $row["UNIVERSITY_ID"];

    //token to activate the account
    $activateToken = bin2hex(random_bytes(32)); // 64-character random string
    // Insert the new user into the USER table using prepare and bind to avoid sql injection
    $stmt = $conn->prepare("INSERT INTO USER (FNAME, LNAME, REGISTER_EMAIL, UNIVERSITY_ID, PASSWORD, USER_ROLE , JOIN_DATE , PROFILE_PIC , ACTIVATETOKEN) 
    VALUES (?, ?, ?, ?, ?, ? , ? , ? , ?)");
    $stmt->bind_param("sssisssbs", $FName, $LName, $email, $universID, $Password, $userType , date("Y-m-d H:i:s") , $defaultPic , $activateToken);
   // Send binary data for the PROFILE_PIC column
   $stmt->send_long_data(7, $defaultPic); // 8 is the index of PROFILE_PIC in the bind_param call

    //redirect the user to the homepage
    if ($stmt->execute()) {
        $stmtUserId = $conn->prepare("SELECT USERID FROM USER WHERE REGISTER_EMAIL = ?");
        $stmtUserId->bind_param("s", $email);
        $stmtUserId->execute();
        $resultUserId = $stmtUserId->get_result();
        $newUserId = $resultUserId->fetch_assoc()["USERID"];

        // Prepare the email content
        $activeLink = "http://localhost/Unitt/public/auth/activateAccount.php?token=" . $activateToken . "&userid=" . $newUserId;
        $subject = "Activate Unitt account";
        $htmlContent = "
            <h1>Ativate your account</h1>
            <p>click at the following link to active your acount</p>
            <a href='$activeLink'>Activate account</a>
            <p>If you didn't sign up in Unitt, please ignore this email</p>
        ";
        // Send the email
        sendEmail($email, $subject, $htmlContent);
        $isActive = false;

        //add notification to the new user 
        $stmtNotif = $conn->prepare("INSERT INTO NOTIFICATIONS (Type  , Receiver , NotificationTime) VALUES (? ,? ,?)");
        $notifType = "newUser";
        $stmtNotif->bind_param("sis" , $notifType , $newUserId , date("Y-m-d H:i:s"));
        $stmtNotif->execute();
        $_SESSION['IS_ACTIVE'] = false;


        header("Location: SignInUp.php");
        exit;
    } 
    }
    ob_end_flush();
}

?>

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
                    <form action="" class="sign-in-form" method="POST">
                        <h2 class=" title">Login</h2>
                        <div class="input-field">
                            <input type="text" placeholder="" name="loginEmail">
                            <label class = "input-label"><i class="fa-solid fa-envelope"></i> email</label>
                        </div>
                        <div class="input-field forget">
                            <input type="password" placeholder="" name="loginPassword">
                            <label class = "input-label"><i class="fa-solid fa-lock"></i> passowrd</label>
                            <div class="forget-remember">
                                <div class="remember"><input type="checkbox" name="rememberMe" id="rememberMe"> <label for="rememberMe">Remember me</label></div>
                            <a href="forgetPassword/forgetPassword.php">forget password?</a>
                            </div>
                        </div>
                        <?php if($isActive == false){
                            echo '<div class="invalid-in is-active">this account is not active, please check your email</div>';
                        }?>
                        <?php if($isBanned == true){
                            echo '<div class="invalid-in is-active">this account is banned</div>';
                        }?>
                        <?php if($isCorrectUeser == false){
                            echo '<div class="invalid-in is-active">Invalid password or email</div>';
                        }?>
                        <div class="invalid-in">Invalid password or email</div>
                        <input type="submit" value="Login" id="open" class="btn solid" />
                    </form>
                    <form action="" class="sign-up-form" method="POST">
                        <br>
                        <br>
                        <h2 class="title">Sign Up</h2>
                        <div class="name">
                            <div class="checking">
                                <div class="input-field">
                                    <input type="text" placeholder="" name="FName">
                                    <label class = "input-label"><i class="fa-solid fa-user"></i> first name</label>
                                </div>
                                <p>invalid name</p>
                            </div>
                            <div class="checking">
                                <div class="input-field">
                                    <input type="text" placeholder="" name="LName">
                                    <label class = "input-label"><i class="fa-solid fa-user"></i> last name</label>
                                </div>
                                <p>invalid name</p>
                            </div>
                        </div>
                        <div class="checking">
                            <div class="input-field educational-email">
                                <input type="email" placeholder="" name="email">
                                <label class = "input-label"><i class="fa-solid fa-envelope"></i> email</label>
                                <div>Don't have educational email? <a href="../Contact_Us/contact.php"><span> Contact Us</span></a></div>
                            </div>
                            <p>invalid email</p>
                            <?php if($isEmailTaken){?>
                            <p style="display: block !important" id = "isEmailTaken">This email is already taken</p>
                            <?php }?>
                        </div>
                        <div class="input-field dropdown">
                            <input type="text" placeholder="" name="University">
                            <label class = "input-label"><i class="fa-solid fa-lock"></i> University</label>
                            <div class="dropdown-list" id="universityList">
                                <p>ENSIA</p>
                                <p>ESI</p>
                                <p>ESTIN</p>
                            </div>
                        </div>
                        <div class="checking">
                            <div class="input-field">
                                <input type="password" placeholder="" name="Password">
                                <label class = "input-label"><i class="fa-solid fa-lock"></i> password</label>
                            </div>
                            <p>invalid password</p>
                        </div>
                        <div class="user-type">
                            <div class="input-field">
                                <input type="radio" name="userType" value="Teacher" id="Teacher">
                                <label for="Teacher" class = "input-label">Teacher</label>
                            </div>
                            <div class="input-field">
                                <input type="radio" name="userType" value="Student" id="Student">
                                <label for="Student" class = "input-label">Student</label>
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
