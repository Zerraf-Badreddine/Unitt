<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];
$privilege = $_SESSION['privilege'];

switch ($privilege) {
    case 1:
        $role = "Admin";
        break;
    case 2:
        $role = "Super Admin";
        break;
    default:
        session_unset();
        session_destroy();
        header("Location: ../index.php");
        exit();
}

require_once '../conn.php';

$conn = getDbConnection();

if ($conn) {
    $sql = "SELECT PROFILE_PIC FROM USER WHERE username = :username";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($result) {
    $profile_pic = "data:image/jpeg;base64," . base64_encode($result['PROFILE_PIC']);
} else {
    $profile_pic = "https://placehold.co/40x40";
}


?>
<nav class="sidebar" id="sidebar">
    <div class="profile">
        <img src="<?= htmlspecialchars($profile_pic); ?>" alt="profile picture">
        <div>
            <div class="name"><?= htmlspecialchars($username); ?></div>
            <div class="role"><?= htmlspecialchars($role); ?></div>
        </div>
    </div>

    <ul class="nav-items">
        <li>
            <a href="stats.php" id="stats">
                <i class="fa-solid fa-chart-line"></i>
                <span>Stats</span>
            </a>
        </li>
        <li>
            <a href="feeds.php" id="feeds">
                <i class="fa-solid fa-rss"></i>
                <span>Feeds</span>
            </a>
        </li>
        <li>
            <a href="users.php" id="users">
                <i class="fa-solid fa-user"></i>
                <span>Users</span>
            </a>
        </li>
        <li>
            <a href="reports.php" id="reports">
                <i class="fa-solid fa-flag"></i>
                <span>Reports</span>
            </a>
        </li>
        <li>
            <a href="universes_requests.php" id="universes-requests">
                <i class="fa-solid fa-folder-plus"></i>
                <span>UniVerse Requests</span>
            </a>
        </li>
        <li>
            <a href="register_requests.php" id="register-requests">
                <i class="fa-solid fa-user-plus"></i>
                <span>Register Requests</span>
            </a>
        </li>
    </ul>

    <form action="../logout.php" method="POST" class="footer">
        <button type="submit" id="logout" class="logout">
            <i class="fa-solid fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </form>

    <button class="toggle-btn" id="toggle-sidebar">
        <i class="fas fa-chevron-left"></i>
    </button>
</nav>