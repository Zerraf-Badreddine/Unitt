<?php

session_start();

require 'db_connection.php';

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
        $conn->begin_transaction();

        try {
            $insert_reply_query = "
                INSERT INTO REPLY (Content, UploadTime, CommentID, Owner)
                VALUES (?, NOW(), ?, ?)
            ";

            if ($stmt = $conn->prepare($insert_reply_query)) {
                $stmt->bind_param('sii', $reply_content, $comment_id, $user_id);
                $stmt->execute();
                $stmt->close();
            } else {
                throw new Exception('Failed to prepare reply query.');
            }

            $post_id_query = "SELECT PostID FROM POST_COMMENT WHERE ID = ?";
            $post_id = null;
            if ($stmt = $conn->prepare($post_id_query)) {
                $stmt->bind_param('i', $comment_id);
                $stmt->execute();
                $stmt->bind_result($post_id);
                $stmt->fetch();
                $stmt->close();
            } else {
                throw new Exception('Failed to prepare post ID query.');
            }

            if (!$post_id) {
                throw new Exception('Post ID not found for the given comment.');
            }

            $comment_owner_query = "SELECT Owner FROM POST_COMMENT WHERE ID = ?";
            $comment_owner = null;
            if ($stmt = $conn->prepare($comment_owner_query)) {
                $stmt->bind_param('i', $comment_id);
                $stmt->execute();
                $stmt->bind_result($comment_owner);
                $stmt->fetch();
                $stmt->close();
            } else {
                throw new Exception('Failed to prepare comment owner query.');
            }

            if ($comment_owner && $comment_owner != $user_id) {
                $insert_notification_query = "
                    INSERT INTO NOTIFICATIONS (Type, ContentId, Receiver, Sender, NotificationTime)
                    VALUES ('Reply', ?, ?, ?, NOW())
                ";
                if ($stmt = $conn->prepare($insert_notification_query)) {
                    $stmt->bind_param('iii', $post_id, $comment_owner, $user_id);
                    $stmt->execute();
                    $stmt->close();
                } else {
                    throw new Exception('Failed to prepare notification query.');
                }
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Reply submitted successfully.']);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Reply content cannot be empty.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
