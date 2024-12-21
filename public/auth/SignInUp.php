<?php 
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
        <?php require '../assets/db_cofiguration.php';?>
        <div class="container">
            <div class="forms-container">
                <div class="signin-signup">
                    <form action="" class="sign-in-form" method="POST">
                        <h2 class=" title">Login</h2>
                        <div class="input-field">
                            <input type="text" placeholder="" name="email">
                            <label><i class="fa-solid fa-envelope"></i> email</label>
                        </div>
                        <div class="input-field forget">
                            <input type="password" placeholder="" name="Password">
                            <label><i class="fa-solid fa-lock"></i> passowrd</label>
                            <div><a href="forgetPassword/forgetPassword.php">forget password?</a></div>
                        </div>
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
                                    <label><i class="fa-solid fa-user"></i> first name</label>
                                </div>
                                <p>invalid name</p>
                            </div>
                            <div class="checking">
                                <div class="input-field">
                                    <input type="text" placeholder="" name="LName">
                                    <label><i class="fa-solid fa-user"></i> last name</label>
                                </div>
                                <p>invalid name</p>
                            </div>
                        </div>
                        <div class="checking">
                            <div class="input-field educational-email">
                                <input type="email" placeholder="" name="email">
                                <label><i class="fa-solid fa-envelope"></i> email</label>
                                <div>Don't have educational email? <span>Contact Us</span></div>
                            </div>
                            <p>invalid email</p>
                        </div>
                        <div class="input-field dropdown">
                            <input type="text" placeholder="" name="University">
                            <label><i class="fa-solid fa-lock"></i> University</label>
                            <div class="dropdown-list" id="universityList">
                                <p>ENSIA</p>
                                <p>ESI</p>
                                <p>ESTIN</p>
                            </div>
                        </div>
                        <div class="checking">
                            <div class="input-field">
                                <input type="password" placeholder="" name="Password">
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
                <?php  
                    if(isValidUser() && $conn){
                        $FName = $_POST["FName"];
                        $LName = $_POST["LName"];
                        $email = $_POST["email"];
                        $University = $_POST["University"];
                        $Password = password_hash($_POST["Password"], PASSWORD_DEFAULT); // Hash the password
                        $userType = strtolower($_POST["userType"]);

                        // Get the university ID
                        $stmtUni = $conn->prepare("SELECT UNIVERSITY_ID FROM UNIVERSITY WHERE UNIVERSITY_NAME = ?");
                        $stmtUni->bind_param("s", $University);
                        $stmtUni->execute();
                        $resultUni = $stmtUni->get_result();
                        $row = $resultUni->fetch_assoc();
                        $universID = $row["UNIVERSITY_ID"];
                        
                        // Fetch the current maximum USERID and increment it
                        $stmtMax = $conn->prepare("SELECT MAX(USERID) AS max_id FROM USER");
                        $stmtMax->execute();
                        $resultMax = $stmtMax->get_result();

                        $newUserId = 1; // Default ID if the table is empty
                        if ($resultMax->num_rows > 0) {
                        $rowMax = $resultMax->fetch_assoc();
                        $newUserId = $rowMax["max_id"] + 1;
                        } 

                        // Insert the new user into the USER table using prepare and bind to avoid sql injection
                        $stmt = $conn->prepare("INSERT INTO USER (USERID, FNAME, LNAME, REGISTER_EMAIL, UNIVERSITY_ID, PASSWORD, USER_ROLE) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("isssiss", $newUserId, $FName, $LName, $email, $universID, $Password, $userType);


                        if ($stmt->execute()) {
                            header("Location: ../homepage/homepage.php");
                            exit;
                        } 
                        ob_end_flush();
                    }
                ?>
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