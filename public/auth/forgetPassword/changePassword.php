<?php
require '../../../private/db_connection.php';

$isMatch = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_GET['token'] ?? null; // Get the token from the URL
    $newPassword = $_POST['new_password'] ?? null;
    $confirmPassword = $_POST['confirm_password'] ?? null;
    if ($token && $newPassword && $confirmPassword) {
        if ($newPassword === $confirmPassword) {
            // Validate the token
            $stmt = $conn->prepare("SELECT USER_ID, TOKEN_EXPIRY FROM PASSWORD_RESET WHERE RESET_TOKEN = ?");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $userId = $row['USER_ID'];
                $expiry = $row['TOKEN_EXPIRY'];

                // Check if the token has expired
                if (strtotime($expiry) > time()) {
                    // Hash the new password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    // Update the user's password
                    $updateStmt = $conn->prepare("UPDATE USER SET PASSWORD = ? WHERE USERID = ?");
                    $updateStmt->bind_param("si", $hashedPassword, $userId);
                    $updateStmt->execute();

                    // Redirect to success page
                    header("Location: resetSuccess.php");
                    exit;
                } else {
                    // Token expired
                    header("Location: expired.php");
                    exit;
                }
            }else{
                header("Location: invalidToken.php");
                    exit;
            } 
        } else {
            // Passwords do not match
            $isMatch = false;
            
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../../assets/css/changePassword.css" />
    <title>Change Password</title>
</head>

<body>
    <form action="#" method="POST">
        <div class="form">
            <div class="title">Reset Password</div>
            <div class="input-field">
                <input type="password" placeholder="" required name="new_password">
                <label><i class="fa-solid fa-lock"></i> new password</label>
            </div>
            <div class="input-field">
                <input type="password" placeholder="" required name = "confirm_password">
                <label><i class="fa-solid fa-lock"></i> confirm new password</label>
            </div>
            <?php if($isMatch == false){
                echo '<div class="is-match">password are not the same</div>';
            }?>
            <input type="submit" value="done" class="btn solid" />
        </div>
    </form>

    <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>
</body>

</html>
