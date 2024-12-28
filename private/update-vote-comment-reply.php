<?php
session_start();
include 'db_connection.php';

if (isset($_SESSION['USERID']) && (isset($_POST['post_id']) || isset($_POST['comment_id']) || isset($_POST['reply_id'])) && isset($_POST['vote_type'])) {
    $userId = $_SESSION['USERID'];
    $voteType = $_POST['vote_type'];

    if (isset($_POST['post_id'])) {
        $postId = $_POST['post_id'];
        $type = 'Post';
        $votedOnID = $postId;
    } elseif (isset($_POST['comment_id'])) {
        $commentId = $_POST['comment_id'];
        $type = 'Comment';
        $votedOnID = $commentId;
    } else {
        $replyId = $_POST['reply_id'];
        $type = 'Reply';
        $votedOnID = $replyId;
    }

    $conn->begin_transaction();

    try {
        if ($voteType === 'upvote') {
            $query = "INSERT INTO VOTE (Type, Value, VotedOnID, Owner) 
                      VALUES (?, 1, ?, ?) 
                      ON DUPLICATE KEY UPDATE Value = 1";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sii", $type, $votedOnID, $userId);
            $stmt->execute();
        } elseif ($voteType === 'downvote') {
            $query = "INSERT INTO VOTE (Type, Value, VotedOnID, Owner) 
                      VALUES (?, -1, ?, ?) 
                      ON DUPLICATE KEY UPDATE Value = -1";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sii", $type, $votedOnID, $userId);
            $stmt->execute();
        } elseif ($voteType === 'remove') {
            $query = "DELETE FROM VOTE WHERE VotedOnID = ? AND Owner = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $votedOnID, $userId);
            $stmt->execute();
        }

        $countQuery = "SELECT SUM(Value) AS new_vote_count FROM VOTE WHERE VotedOnID = ? AND Type = ?";
        $stmt = $conn->prepare($countQuery);
        $stmt->bind_param("is", $votedOnID, $type);
        $stmt->execute();
        $result = $stmt->get_result();
        $voteCount = 0;
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $voteCount = $row['new_vote_count'];
        }

        $conn->commit();

        echo json_encode(['success' => true, 'new_vote_count' => $voteCount]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false]);
    }
}
