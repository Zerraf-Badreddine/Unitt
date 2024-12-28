<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['USERID'];
    $comment_id = intval($_POST['comment_id']);
    $updated_content = trim($_POST['updated_content']);

    if (empty($updated_content)) {
        echo json_encode(['success' => false, 'message' => 'Content cannot be empty.']);
        exit;
    }

    $query = "SELECT Owner FROM POST_COMMENT WHERE ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $comment_id);
    $stmt->execute();
    $stmt->bind_result($owner_id);
    $stmt->fetch();
    $stmt->close();

    if ($owner_id != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized action.']);
        exit;
    }

    $update_query = "UPDATE POST_COMMENT SET Content = ? WHERE ID = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param('si', $updated_content, $comment_id);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true, 'message' => 'Comment updated successfully.']);
}
?>

