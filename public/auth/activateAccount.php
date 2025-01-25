<?php
require '../../private/db_connection.php';
session_start();
if(isset($_GET["token"])  && isset($_GET["userid"])){
    $stmtUser = $conn->prepare("SELECT ACTIVATETOKEN FROM USER WHERE USERID = ?");
    $stmtUser->bind_param("i", $_GET["userid"]);
    $stmtUser->execute();
    $resultUser = $stmtUser->get_result();
    $row = $resultUser->fetch_assoc();
    if($_GET["token"] == $row["ACTIVATETOKEN"]){
        $stmtUpdate = $conn->prepare("UPDATE USER SET ISACTIVE = ? WHERE USERID = ?");
        $isActive = "1";
        $_SESSION['IS_ACTIVE'] = true;
        $stmtUpdate->bind_param("si", $isActive , $_GET["userid"]);
        $stmtUpdate->execute();
    }
}else{
    header("Location: SignInUp.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../assets/css/activateAccount.css" />
    <title>request</title>
</head>

<body>
    <div class="container">
        <div class="fail-icon"><i class="fa-solid fa-check"></i></div>
        <div class="title">Your account is active now</div>
        <p class="re-enter"><a href="SignInUp.php">go back to login page</a></p>
    </div>
    <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>
</body>

</html>
