<?php
session_start();
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['USERID'];
    $reply_id = intval($_POST['reply_id']);

    $query = "SELECT Owner FROM REPLY WHERE ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $reply_id);
    $stmt->execute();
    $stmt->bind_result($owner_id);
    $stmt->fetch();
    $stmt->close();

    if ($owner_id != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized action.']);
        exit;
    }

    $delete_query = "DELETE FROM REPLY WHERE ID = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param('i', $reply_id);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true, 'message' => 'Reply deleted successfully.']);
}
?>
