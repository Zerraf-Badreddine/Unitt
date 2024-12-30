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
        $conn->begin_transaction();

        try {
            $insert_comment_query = "
                INSERT INTO POST_COMMENT (Content, UploadTime, PostID, Owner)
                VALUES (?, NOW(), ?, ?)
            ";

            $comment_id = null;
            if ($stmt = $conn->prepare($insert_comment_query)) {
                $stmt->bind_param('sii', $comment_content, $post_id, $user_id);
                $stmt->execute();
                $comment_id = $stmt->insert_id;
                $stmt->close();
            } else {
                throw new Exception('Failed to prepare comment query.');
            }

            $post_owner_query = "SELECT Owner FROM POST WHERE ID = ?";
            $post_owner = null;
            if ($stmt = $conn->prepare($post_owner_query)) {
                $stmt->bind_param('i', $post_id);
                $stmt->execute();
                $stmt->bind_result($post_owner);
                $stmt->fetch();
                $stmt->close();
            } else {
                throw new Exception('Failed to prepare post owner query.');
            }

            if ($post_owner && $post_owner != $user_id) {
                $insert_notification_query = "
                    INSERT INTO NOTIFICATIONS (Type, ContentId, Receiver, Sender, NotificationTime)
                    VALUES ('Comment', ?, ?, ?, NOW())
                ";
                if ($stmt = $conn->prepare($insert_notification_query)) {
                    $stmt->bind_param('iii', $comment_id, $post_owner, $user_id);
                    $stmt->execute();
                    $stmt->close();
                } else {
                    throw new Exception('Failed to prepare notification query.');
                }
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Comment submitted successfully.']);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Comment content cannot be empty.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
