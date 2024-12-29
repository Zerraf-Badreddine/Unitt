<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['content_id'], $_POST['content_type'], $_POST['reason']) || empty($_POST['reason'])) {
        die("Invalid request.");
    }

    $content_id = intval($_POST['content_id']);
    $content_type = $_POST['content_type'];
    $reason = htmlspecialchars(trim($_POST['reason']));
    $reporter_id = $_SESSION['USERID'];
    $valid_types = ['Comment', 'Reply'];

    if (!in_array($content_type, $valid_types)) {
        die("Invalid content type.");
    }

    if ($content_type == 'Comment') {
        $content_table = 'POST_COMMENT';
    } else {
        $content_table = strtoupper($content_type);
    }

    $check_query = "
    SELECT COUNT(*) FROM REPORT
    WHERE ReportedContentID = ? AND Reporter = ? AND Type = ?
    ";

    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param('iis', $content_id, $reporter_id, $content_type);
    $check_stmt->execute();
    $check_stmt->bind_result($existing_reports);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($existing_reports > 0) {
        echo json_encode(['success' => false, 'message' => 'You have already reported this content.']);
        $conn->close();
        exit();
    }

    $query = "
    INSERT INTO REPORT (Type, Reason, ReportedContentID, Reporter, ReportedUserID)
    SELECT ?, ?, ?, ?, c.owner
    FROM USER u
    INNER JOIN $content_table c ON c.ID = ?
    WHERE c.ID = ?
    LIMIT 1
";


    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssiiii', $content_type, $reason, $content_id, $reporter_id, $content_id, $content_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Report submitted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit the report.']);
    }

    $stmt->close();
    $conn->close();
} else {
    die("Invalid request method.");
}


