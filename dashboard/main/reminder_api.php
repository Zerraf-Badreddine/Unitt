<?php
session_start();
require_once '../conn.php';

if (!isset($_SESSION['user_id'])) {
    session_unset();
    session_destroy();
    header('../index.php');
    exit();
}

$conn = getDbConnection();
if (!$conn) {
    echo json_encode(['error' => 'Connection failed, try again later']);
    exit();
}

$adminId = $_SESSION['user_id'];

$action = $_POST['action'] ?? null;

if ($action === 'add') {
    $content = trim($_POST['content'] ?? '');
    $expDate = trim($_POST['exp_date'] ?? '');

    if (empty($content) || empty($expDate)) {
        echo json_encode(['error' => 'Invalid input']);
        exit();
    }

    // Check if the expiration date is in the future
    $currentDate = new DateTime();
    $expirationDate = new DateTime($expDate);

    if ($expirationDate <= $currentDate) {
        echo json_encode(['error' => 'Expiration date must be in the future']);
        exit();
    }

    try {
        $stmt = $conn->prepare("INSERT INTO reminders (remind_content, remind_date, remind_exp_date, admin, remind_status) VALUES (:content, NOW(), :exp_date, :admin, 0)");
        $stmt->execute(['content' => $content, 'exp_date' => $expDate, 'admin' => $adminId]);
        echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to add reminder, please try again later']);
    }

} elseif ($action === 'delete') {
    $id = $_POST['id'] ?? null;
    $privilege = $_SESSION['privilege'] ?? 1; // Assume privilege 1 by default

    if (!$id) {
        echo json_encode(['error' => 'Invalid input']);
        exit();
    }

    try {
        // Check if the reminder belongs to the user
        $stmt = $conn->prepare("SELECT admin FROM reminders WHERE remind_ID = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            echo json_encode(['error' => 'Reminder not found']);
            exit();
        }

        $reminderAdmin = $result['admin'];

        // Allow deletion if super admin or owner
        if ($privilege == 2 || $reminderAdmin == $adminId) {
            $stmt = $conn->prepare("DELETE FROM reminders WHERE remind_ID = :id");
            $stmt->execute(['id' => $id]);
            echo json_encode(['success' => true]);
        } else {
            // Block deletion for non-super-admins trying to delete others' reminders
            echo json_encode(['error' => 'You do not have permission to delete this reminder']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to delete reminder, please try again later']);
    }
} elseif ($action === 'update') {
    $id = $_POST['id'] ?? null;
    $content = trim($_POST['content'] ?? '');
    $privilege = $_SESSION['privilege'] ?? 1; // Assume privilege 1 by default

    if (!$id || empty($content)) {
        echo json_encode(['error' => 'Invalid input']);
        exit();
    }

    try {
        // Check if the reminder belongs to the user
        $stmt = $conn->prepare("SELECT admin FROM reminders WHERE remind_ID = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            echo json_encode(['error' => 'Reminder not found']);
            exit();
        }

        $reminderAdmin = $result['admin'];

        // Allow edit if super admin or owner
        if ($privilege == 2 || $reminderAdmin == $adminId) {
            $stmt = $conn->prepare("UPDATE reminders SET remind_content = :content WHERE remind_ID = :id");
            $stmt->execute(['content' => $content, 'id' => $id]);
            echo json_encode(['success' => true]);
        } else {
            // Block edit for non-super-admins trying to edit others' reminders
            echo json_encode(['error' => 'You do not have permission to edit this reminder']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to update reminder, please try again later']);
    }
} elseif ($action === 'fetch') {
    try {
        $stmt = $conn->prepare("
            SELECT reminders.*, USER.FNAME 
            FROM reminders 
            LEFT JOIN USER ON reminders.admin = USER.USERID
            ORDER BY 
                CASE WHEN reminders.admin = :admin THEN 0 ELSE 1 END, 
                reminders.remind_exp_date ASC
        ");
        $stmt->execute(['admin' => $adminId]);

        $reminders = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $row['admin_name'] = ($row['admin'] == $adminId) ? 'You' : $row['FNAME'];
            $reminders[] = $row;
        }

        echo json_encode($reminders);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to fetch reminders, try to refresh the page']);
    }
} elseif ($action === 'updateExpired') {
    try {
        $currentDate = date('Y-m-d H:i:s'); // Get current timestamp
        $stmt = $conn->prepare("UPDATE reminders SET remind_status = 1 WHERE remind_exp_date < :currentDate AND remind_status = 0");
        $stmt->execute(['currentDate' => $currentDate]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to update expired reminders']);
    }
} else {
    echo json_encode(['error' => 'Invalid action']);
}
?>