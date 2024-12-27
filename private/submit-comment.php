<?php
session_start();

include 'db_connection.php';

header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment_content'], $_POST['post_id'])) {
    $comment_content = htmlspecialchars($_POST['comment_content']);
    $post_id = intval($_POST['post_id']);
    $user_id = $_SESSION['USERID'] ?? null;

    if (!$user_id) {
        echo json_encode(['success' => false, 'message' => 'User not logged in.']);
        exit;
    }

    if (!empty($comment_content)) {
        $insert_comment_query = "
            INSERT INTO POST_COMMENT (Content, UploadTime, PostID, Owner)
            VALUES (?, NOW(), ?, ?)
        ";

        if ($stmt = $conn->prepare($insert_comment_query)) {
            $stmt->bind_param('sii', $comment_content, $post_id, $user_id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Comment submitted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to submit the comment.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Database query error.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Comment content cannot be empty.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

