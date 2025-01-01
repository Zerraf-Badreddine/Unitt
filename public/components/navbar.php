<?php
// Include the database connection file
require '../../private/db_connection.php';
// Start session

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
        <a href="/Unitt/public/homepage/homepage.php" class="nav-logo">UNITT</a>
        <ul class="nav-menu">
            <li class="nav-item active">
                <a href="/Unitt/public/homepage/homepage.php" class="nav-link">Feeds</a>
            </li>
            <li class="nav-item">
                <a href="/Unitt/public/UniHub/unihub.php" class="nav-link">UniHub</a>
            </li>
            <li class="nav-item">
                <a href="/Unitt/public/Contact_Us/contact.php" class="nav-link">Contact US</a>
            </li>
            <li class="nav-item">
                <a href="/Unitt/public/About_us/about_us.php" class="nav-link">About Us</a>
            </li>
            <li class="nav-item">
                <a
                    href="/Unitt/public/profile/Profile.php<?php echo isset($_SESSION["USERID"]) ? "?userid=" . $_SESSION["USERID"] : "" ?>">
                    <img src="<?php echo $profilePic; ?>" alt="Profile Picture">
                </a>
            </li>
        </ul>
        <div class="bars">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
    </nav>
</header>
