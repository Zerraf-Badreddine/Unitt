<<<<<<< Updated upstream
<?php
require_once __DIR__ . '/../../config.php';
require ROOT_PATH . '/private/db_connection.php';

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

$userId = isset($_SESSION["USERID"]) ? $_SESSION["USERID"] : null;

$profilePic = 'https://placehold.co/50x50'; // Default placeholder image

if ($userId) {
    // Query to get the profile picture (BLOB data)
    $query = "SELECT PROFILE_PIC FROM USER WHERE USERID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($blobPic);
    if ($stmt->fetch()) {
        $profilePic = 'data:image/jpeg;base64,' . base64_encode($blobPic);
    }
    $stmt->close();
}
?>

<header class="header">
    <nav class="navbar">
        <a href="<?php echo BASE_URL . '/homepage/homepage.php'; ?>" class="nav-logo"><img width="50px" height="50px" src="<?php echo BASE_URL; ?>/assets/img/unitt_logo_white.png" /></a>
        <ul class="nav-menu">
            <li class="nav-item active">
                <a href="<?php echo BASE_URL . '/homepage/homepage.php'; ?>" class="nav-link">Feeds</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL . '/UniHub/unihub.php'; ?>" class="nav-link">UniHub</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL . '/Contact_Us/contact.php'; ?>" class="nav-link">Contact US</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL . '/About_us/about_us.php'; ?>" class="nav-link">About Us</a>
            </li>

            <?php 
            if($userId){
            echo <<< "here"
            <li class="nav-item">
                <a href="/Unitt/public/profile/Profile.php?userid=$userId">
                    <img src="$profilePic" alt="Profile Picture">
                </a>
            </li>
            here;
            }
            else{
                echo '<li class="nav-item">
                <a href="' . BASE_URL . '/auth/SignInUp.php" class="nav-link">Join Us</a>
            </li>';
            

            }
            ?>
=======
<header class="header">
    <nav class="navbar">
        <a href="#" class="nav-logo">UNITT</a>
        <ul class="nav-menu">
            <li class="nav-item active">
                <a href="#" class="nav-link">Feeds</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">UniHub</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">Contact US</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">About Us</a>
            </li>
>>>>>>> Stashed changes
        </ul>
        <div class="bars">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
    </nav>
<<<<<<< Updated upstream
</header>
=======
</header>
>>>>>>> Stashed changes
