<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php';
require_once '../conn.php';
require_once './notify_unbanned.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Session expired. Please log in again."]);
    exit;
}

notifyUnbannedUsers();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['action'])) {
        echo json_encode(["success" => false, "message" => "No action specified."]);
        exit;
    }

    switch ($data['action']) {
        case 'unban':
            if (isset($data['userId'])) {
                unbanUser($data['userId']);
            } else {
                echo json_encode(["success" => false, "message" => "User ID is missing."]);
            }
            exit;

        case 'ban':
            if (isset($data['userId'], $data['note'], $data['duration'])) {
                banUser($data['userId'], $data['note'], $data['duration']);
            } else {
                echo json_encode(["success" => false, "message" => "Invalid ban data provided."]);
            }
            exit;

        default:
            echo json_encode(["success" => false, "message" => "Invalid action."]);
            exit;
    }
}


if (isset($_GET['delete_id'])) {
    $userId = intval($_GET['delete_id']);
    deleteUser($userId);
    exit;
}

function isSuperAdmin()
{
    return isset($_SESSION['privilege']) && $_SESSION['privilege'] === 2;
}

function fetchUsers()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $stmt = $conn->prepare("
        SELECT USERID, FNAME, PROFILE_PIC,  LNAME, REGISTER_EMAIL, USER_ROLE, PRIVILEGE 
        FROM USER 
        WHERE IS_DEL_BAN = 0
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fetchBannedUsers()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $stmt = $conn->prepare("
        SELECT u.USERID, u.PROFILE_PIC, u.FNAME, u.LNAME, u.REGISTER_EMAIL, u.USER_ROLE, b.note, b.ban_end_date 
        FROM USER u
        INNER JOIN banned_users b ON u.USERID = b.USER
        WHERE u.IS_DEL_BAN = 2
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fetchAdmins()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $stmt = $conn->prepare("
        SELECT USERID, PROFILE_PIC, FNAME, LNAME, REGISTER_EMAIL, PRIVILEGE 
        FROM USER 
        WHERE PRIVILEGE > 0 AND IS_DEL_BAN = 0
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function fetchDeletedUsers()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $query = "SELECT USERID, PROFILE_PIC, FNAME, LNAME, REGISTER_EMAIL, USER_ROLE FROM USER WHERE IS_DEL_BAN = 1";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function sendEmail($recipient, $subject, $htmlContent)
{
    $mail = new PHPMailer(true);

    try {
        // SMTP server configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'adm.unitt.db@gmail.com';
        $mail->Password = 'csgkdoeiviogerbw';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email settings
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


function deleteUser($userId)
{
    header('Content-Type: application/json'); // Set JSON header

    $conn = getDbConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        // Prevent self-deletion
        if ($userId == $_SESSION['user_id']) {
            throw new Exception("You cannot delete yourself.");
        }

        // Fetch the target user's privilege level
        $stmt = $conn->prepare("SELECT PRIVILEGE, FNAME, LNAME, REGISTER_EMAIL FROM USER WHERE USERID = ?");
        $stmt->execute([$userId]);
        $userDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$userDetails) {
            throw new Exception("Target user does not exist.");
        }

        $targetPrivilege = $userDetails['PRIVILEGE'];
        $userName = $userDetails['FNAME'] . ' ' . $userDetails['LNAME'];
        $userEmail = $userDetails['REGISTER_EMAIL'];

        // Fetch the current user's privilege level
        $currentPrivilege = $_SESSION['privilege'] ?? 0;

        // Define deletion rules
        if ($currentPrivilege !== 2) {
            throw new Exception("Only super admins can delete users.");
        }

        if ($targetPrivilege === 2) {
            throw new Exception("Super admins cannot delete other super admins.");
        }

        // Perform deletion by setting IS_DEL_BAN to 1
        $stmt = $conn->prepare("UPDATE USER SET IS_DEL_BAN = 1 WHERE USERID = ?");
        $stmt->execute([$userId]);

        // Log the operation
        $adminId = $_SESSION['user_id'];
        $adminName = $_SESSION['username'];
        logOperation($adminId, $adminName, $userId, $userName, 'delete', "User deleted.");

        // Send email notification
        $subject = "Account Deletion Notification";
        $htmlContent = getEmailTemplate("delete", $userName);
        sendEmail($userEmail, $subject, $htmlContent);

        echo json_encode(["success" => true, "message" => "User deleted successfully."]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
}


function banUser($userId, $note, $duration)
{
    header('Content-Type: application/json'); // Set JSON header

    $conn = getDbConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        exit;
    }

    try {
        $conn->beginTransaction();

        // Check user privileges
        $stmt = $conn->prepare("SELECT PRIVILEGE FROM USER WHERE USERID = ?");
        $stmt->execute([$userId]);
        $targetPrivilege = $stmt->fetchColumn();

        if ($targetPrivilege === false) {
            throw new Exception("Target user does not exist.");
        }

        $currentPrivilege = $_SESSION['privilege'] ?? 0;

        if ($_SESSION['user_id'] === $userId) {
            throw new Exception("You cannot ban yourself.");
        }

        if ($currentPrivilege < $targetPrivilege) {
            throw new Exception("You do not have permission to ban this user.");
        }

        // Calculate ban end date
        $banEndDate = $duration ? date('Y-m-d H:i:s', strtotime("+$duration hours")) : null;

        // Update ban status in the database
        $stmt = $conn->prepare("UPDATE USER SET IS_DEL_BAN = 2 WHERE USERID = ?");
        $stmt->execute([$userId]);

        // Insert or update ban details
        $stmt = $conn->prepare("INSERT INTO banned_users (USER, note, ban_end_date) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE note = ?, ban_end_date = ?");
        $stmt->execute([$userId, $note, $banEndDate, $note, $banEndDate]);

        $conn->commit();

        // Log operation
        $adminId = $_SESSION['user_id'];
        $adminName = $_SESSION['username'];  // Assuming the username is stored in the session
        $targetUserName = getUserName($userId); // Function to fetch user's full name
        $opDetails = $banEndDate ? "Banned until $banEndDate. Reason: $note" : "Permanently banned. Reason: $note";
        logOperation($adminId, $adminName, $userId, $targetUserName, 'ban', $opDetails);

        // Send email notification
        $userDetails = getUserDetails($userId);
        if ($userDetails) {
            $userEmail = $userDetails['REGISTER_EMAIL'];
            $userName = $userDetails['FNAME'] . ' ' . $userDetails['LNAME'];
            $additionalInfo = "Reason: $note<br>Duration: " . ($duration ? "$duration hours" : "Permanent");

            $subject = "Account Ban Notification";
            $htmlContent = getEmailTemplate("ban", $userName, $additionalInfo);
            sendEmail($userEmail, $subject, $htmlContent);
        }

        echo json_encode(["success" => true, "message" => "User banned successfully."]);
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
        exit;
    }
}


function unbanUser($userId)
{
    header('Content-Type: application/json'); // Set the correct response header for JSON

    if (!isSuperAdmin()) {
        echo json_encode(["success" => false, "message" => "You do not have permission to unban users."]);
        exit;
    }

    $conn = getDbConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        exit;
    }

    try {
        // Fetch user info
        $stmt = $conn->prepare("SELECT FNAME, LNAME, REGISTER_EMAIL FROM USER WHERE USERID = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            throw new Exception("User not found.");
        }

        $conn->beginTransaction();

        // Remove ban
        $stmt = $conn->prepare("DELETE FROM banned_users WHERE USER = ?");
        $stmt->execute([$userId]);

        $stmt = $conn->prepare("UPDATE USER SET IS_DEL_BAN = 0 WHERE USERID = ?");
        $stmt->execute([$userId]);

        $conn->commit();

        // Log operation
        $adminId = $_SESSION['user_id'];
        $adminName = $_SESSION['username'];
        $targetUserName = getUserName($userId); // Fetch the user's full name
        logOperation($adminId, $adminName, $userId, $targetUserName, 'unban', "User unbanned.");

        // Send email notification
        $userName = $user['FNAME'] . ' ' . $user['LNAME'];
        $additionalInfo = "Your account has been restored to normal status.";
        $subject = "Account Unban Notification";
        $htmlContent = getEmailTemplate("unban", $userName, $additionalInfo);
        sendEmail($user['REGISTER_EMAIL'], $subject, $htmlContent);

        echo json_encode(["success" => true, "message" => "User unbanned successfully."]);
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
        exit;
    }
}


$users = fetchUsers();
$admins = fetchAdmins();
$bannedUsers = fetchBannedUsers();
$deletedUsers = fetchDeletedUsers();

function logOperation($adminId, $adminName, $targetUserId, $targetUserName, $opType, $opDetails)
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection error while logging operation.");
        return;
    }

    try {
        $stmt = $conn->prepare(
            "INSERT INTO recent_operations (admin_id, admin_name, target_user_id, target_user_name, op_type, op_details) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$adminId, $adminName, $targetUserId, $targetUserName, $opType, $opDetails]);
    } catch (Exception $e) {
        error_log("Failed to log operation: " . $e->getMessage());
    }
}

function getEmailTemplate($action, $userName, $additionalInfo = '')
{
    $styles = "
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
            body {
                font-family: poppins, Arial, sans-serif;
                background-color: #f9f9f9;
                margin: 0;
                padding: 0;
            }
            .email-container {
                background-color: #f8f6f6;
                max-width: 600px;
                margin: 20px auto;
                border: solid #f1f1f1;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 2rem 3rem rgba(0, 0, 0, 0.4);
            }
            .email-header {
                background-color: #716AA4;
                color: #ffffff;
                padding: 20px;
                text-align: center;
                font-size: 24px;
                font-weight: bold;
            }
            .email-body {
                padding: 20px;
                font-size: 16px;
                color: #202528;
                line-height: 1.5;
            }
            .email-body p {
                margin: 15px 0;
            }
            .email-footer {
                background-color: #f1f1f1;
                padding: 10px;
                text-align: center;
                font-size: 12px;
                color: #777777;
            }
            .highlight {
                color: #007bff;
                font-weight: bold;
            }
            .action-info {
                margin: 10px 0;
                padding: 10px 15px;
                font-size: 14px;
                line-height: 1.4;
            }
        </style>
    ";

    $message = "";
    if ($action === "ban") {
        $message = "Dear <span class='highlight'>$userName</span>,<br><br>
        We regret to inform you that your account has been <strong>banned</strong>. Please review the following details:<br>
        <div class='action-info' style='border-left: 4px solid #F7D060; color: #F7D060;'>$additionalInfo</div>If you believe this action was taken in error, please contact support.";
    } elseif ($action === "unban") {
        $message = "Dear <span class='highlight'>$userName</span>,<br><br>
        We are pleased to inform you that your account has been <strong>unbanned</strong>. You can now access our services again.<br>
        <div class='action-info' style='border-left: 4px solid #1B9C85; color: #1B9C85;'>$additionalInfo</div>
        Thank you for your patience.";
    } elseif ($action === "delete") {
        $message = "Dear <span class='highlight'>$userName</span>,<br><br>
        Your account has been <strong>deleted</strong>. If you did not request this or believe this was a mistake, please contact support immediately.";
    }

    return "
        <html>
        <head>$styles</head>
        <body>
            <div class='email-container'>
                <div class='email-header'>
                    Account Notification
                </div>
                <div class='email-body'>
                    $message
                    <br><br>
                    Thank you for being part of our community.<br>
                    The Support Team
                </div>
                <div class='email-footer'>
                    &copy; " . date("Y") . " UNITT. All rights reserved.
                </div>
            </div>
        </body>
        </html>
    ";
}

function getUserDetails($userId)
{
    $conn = getDbConnection();
    if (!$conn) {
        throw new Exception("Database connection error.");
    }

    $stmt = $conn->prepare("SELECT REGISTER_EMAIL, FNAME, LNAME FROM USER WHERE USERID = ?");
    $stmt->execute([$userId]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function setAdmin($userId)
{
    $conn = getDbConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        $stmt = $conn->prepare("UPDATE USER SET PRIVILEGE = 1 WHERE USERID = ?");
        $stmt->execute([$userId]);

        // Log operation
        $adminId = $_SESSION['user_id'];
        $adminName = $_SESSION['username'];
        $targetUserName = getUserName($userId); // Fetch the user's full name
        logOperation($adminId, $adminName, $userId, $targetUserName, 'set_admin', "User promoted to admin.");

        echo json_encode(["success" => true, "message" => "User promoted to admin successfully."]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "Failed to promote user to admin: " . $e->getMessage()]);
    }
}

function removeAdmin($userId)
{
    $conn = getDbConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        $stmt = $conn->prepare("UPDATE USER SET PRIVILEGE = 0 WHERE USERID = ?");
        $stmt->execute([$userId]);

        // Log operation
        $adminId = $_SESSION['user_id'];
        $adminName = $_SESSION['username'];
        $targetUserName = getUserName($userId); // Fetch the user's full name
        logOperation($adminId, $adminName, $userId, $targetUserName, 'remove_admin', "Admin demoted to normal user.");

        echo json_encode(["success" => true, "message" => "Admin privileges removed successfully."]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "Failed to remove admin privileges: " . $e->getMessage()]);
    }
}

function getUserName($userId)
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection error in getUserName.");
        return "Unknown User";
    }

    try {
        $stmt = $conn->prepare("SELECT CONCAT(FNAME, ' ', LNAME) AS full_name FROM USER WHERE USERID = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['full_name'] : "Unknown User";
    } catch (Exception $e) {
        error_log("Error fetching user name: " . $e->getMessage());
        return "Unknown User";
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="../assets/css/main/users.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/main/tables.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
</head>

<body>
    <div class="container">
        <?php include("../components/sidebar.php"); ?>
        <main class="content">
            <header>
                <h1 class="txt title">
                    <i class="fa-solid fa-user"></i>
                    <span>Users</span>
                </h1>
            </header>
            <section class="users-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search users..." class="search-bar">
                    <div class="filters">
                        <button class="btn filter-btn active">All</button>
                        <button class="btn filter-btn">Students</button>
                        <button class="btn filter-btn">Teachers</button>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="4">
                                    <h3>
                                        <i class="fas fa-user"></i>
                                        <span>Users List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>User ID</th>
                                <th>User Info</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <?php if ($user['PRIVILEGE'] == 0): ?>
                                    <tr>
                                        <td>
                                            <span class="user-id"><?= $user['USERID'] ?></span>
                                        </td>
                                        <td>
                                            <div class="user-info">
                                                <?php
                                                if ($user['PROFILE_PIC']) {
                                                    $profilePicBase64 = base64_encode($user['PROFILE_PIC']);
                                                    echo '<img class="profile-pic" src="data:image/jpeg;base64,' . $profilePicBase64 . '" alt="User Image">';
                                                } else {
                                                    echo '<img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">';
                                                }
                                                ?>
                                                <div class="info">
                                                    <div class="info-name"><?= $user['FNAME'] . ' ' . $user['LNAME'] ?></div>
                                                    <div class="email">
                                                        <i class="fas fa-envelope"></i>
                                                        <a href="mailto:<?= $user['REGISTER_EMAIL'] ?>">Send Mail</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="role"><?= ucfirst($user['USER_ROLE']) ?></div>
                                        </td>
                                        <td>
                                            <div class="actions">
                                                <button class="btn delete" onclick="deleteUser(<?= $user['USERID'] ?>);">Delete</button>
                                                <button class="btn ban" onclick="banUser(<?= $user['USERID'] ?>);">Ban</button>
                                                <?php if ($_SESSION['privilege'] == 2): ?>
                                                    <button class="btn set-admin" onclick="setAdmin(<?= $user['USERID'] ?>);">Set Admin</button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admins-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search admins..." class="search-bar">
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="4">
                                    <h3 class="txt title">
                                        <i class="fa-solid fa-user-shield"></i>
                                        <span>Admins List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>Admin ID</th>
                                <th>Admin Info</th>
                                <th>Privilege</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $admin): ?>
                                <tr>
                                    <td><?= $admin['USERID'] ?></td>
                                    <td>
                                        <div class="user-info">
                                            <?php
                                            if ($admin['PROFILE_PIC']) {
                                                $profilePicBase64 = base64_encode($admin['PROFILE_PIC']);
                                                echo '<img class="profile-pic" src="data:image/jpeg;base64,' . $profilePicBase64 . '" alt="User Image">';
                                            } else {
                                                echo '<img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">';
                                            }
                                            ?>
                                            <div class="info">
                                                <div class="info-name"><?= $admin['FNAME'] . ' ' . $admin['LNAME'] ?></div>
                                                <div class="email">
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:<?= $admin['REGISTER_EMAIL'] ?>">Send Mail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="privilege"><?= $admin['PRIVILEGE'] == 1 ? 'Admin' : 'Super Admin' ?></div>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <button class="btn delete" onclick="deleteUser(<?= $admin['USERID'] ?>);">Delete</button>
                                            <button class="btn ban" onclick="banUser(<?= $admin['USERID'] ?>);">Ban</button>
                                            <?php if ($admin['PRIVILEGE'] == 1): ?>
                                                <button class="btn remove-admin" onclick="removeAdmin(<?= $admin['USERID'] ?>);">Remove Admin</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>
            </section>

            <section class="banned-users-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search banned users..." class="search-bar">
                    <div class="filters">
                        <button class="btn filter-btn active">All</button>
                        <button class="btn filter-btn">Students</button>
                        <button class="btn filter-btn">Teachers</button>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="6">
                                    <h3>
                                        <i class="fas fa-ban"></i>
                                        <span>Banned Users List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>User ID</th>
                                <th>User Info</th>
                                <th>Role</th>
                                <th>Notes</th>
                                <th>Ban End Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bannedUsers as $bannedUser): ?>
                                <tr>
                                    <td><?= $bannedUser['USERID'] ?></td>
                                    <td>
                                        <div class="user-info">
                                            <?php
                                            if ($bannedUser['PROFILE_PIC']) {
                                                $profilePicBase64 = base64_encode($bannedUser['PROFILE_PIC']);
                                                echo '<img class="profile-pic" src="data:image/jpeg;base64,' . $profilePicBase64 . '" alt="User Image">';
                                            } else {
                                                echo '<img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">';
                                            }
                                            ?>
                                            <div class="info">
                                                <div class="info-name"><?= $bannedUser['FNAME'] . ' ' . $bannedUser['LNAME'] ?></div>
                                                <div class="email">
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:<?= $bannedUser['REGISTER_EMAIL'] ?>">Send Mail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="role"><?= ucfirst($bannedUser['USER_ROLE']) ?></div>
                                    </td>
                                    <td>
                                        <div class="notes"><?= $bannedUser['note'] ?></div>
                                    </td>
                                    <td>
                                        <div class="ban-end-date">
                                            <?= $bannedUser['ban_end_date'] ? date("Y-m-d H:i:s", strtotime($bannedUser['ban_end_date'])) : "Permanent" ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <button class="btn ban" onclick="unbanUser(<?= $bannedUser['USERID'] ?>)">Unban</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>
            </section>
            <section class="deleted-users-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search deleted users..." class="search-bar">
                    <div class="filters">
                        <button class="btn filter-btn active">All</button>
                        <button class="btn filter-btn">Students</button>
                        <button class="btn filter-btn">Teachers</button>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="4">
                                    <h3>
                                        <i class="fas fa-trash"></i>
                                        <span>Deleted Users List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>User ID</th>
                                <th>User Info</th>
                                <th>Role</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $deletedUsers = fetchDeletedUsers(); ?>
                            <?php foreach ($deletedUsers as $deletedUser): ?>
                                <tr>
                                    <td>
                                        <span class="user-id">
                                            <?= $deletedUser['USERID'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="user-info">
                                            <?php
                                            if ($deletedUser['PROFILE_PIC']) {
                                                $profilePicBase64 = base64_encode($deletedUser['PROFILE_PIC']);
                                                echo '<img class="profile-pic" src="data:image/jpeg;base64,' . $profilePicBase64 . '" alt="User Image">';
                                            } else {
                                                echo '<img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">';
                                            }
                                            ?>
                                            <div class="info-name">
                                                <?= $deletedUser['FNAME'] . ' ' . $deletedUser['LNAME'] ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="role">
                                            <?= ucfirst($deletedUser['USER_ROLE']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="email">
                                            <i class="fas fa-envelope"></i>
                                            <a href="mailto:<?= $deletedUser['REGISTER_EMAIL'] ?>"><?= $deletedUser['REGISTER_EMAIL'] ?>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script src="../assets/js/sidebar.js"></script>
    <script src="../assets/js/filter.js"></script>
    <script src="../assets/js/users.js"></script>
</body>

</html>