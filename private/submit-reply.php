<?php
session_start();

include 'db_connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_content'], $_POST['comment_id'])) {
    $reply_content = htmlspecialchars($_POST['reply_content']);
    $comment_id = intval($_POST['comment_id']);
    $user_id = $_SESSION['USERID'] ?? null;

    if (!$user_id) {
        echo json_encode(['success' => false, 'message' => 'User not logged in.']);
        exit;
    }

    if (!empty($reply_content)) {
        $insert_reply_query = "
            INSERT INTO COMMENT_REPLY (Content, UploadTime, CommentID, Owner)
            VALUES (?, NOW(), ?, ?)
        ";

        if ($stmt = $conn->prepare($insert_reply_query)) {
            $stmt->bind_param('sii', $reply_content, $comment_id, $user_id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Reply submitted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to submit the reply.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Database query error.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Reply content cannot be empty.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

