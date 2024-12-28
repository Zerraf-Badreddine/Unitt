<?php
session_start();
include 'db_connection.php';

if (isset($_SESSION['USERID']) && (isset($_GET['post_id']) || isset($_GET['comment_id']) || isset($_GET['reply_id']))) {
    $userId = $_SESSION['USERID'];

    if (isset($_GET['post_id'])) {
        $votedOnID = $_GET['post_id'];
        $type = 'Post';
    } elseif (isset($_GET['comment_id'])) {
        $votedOnID = $_GET['comment_id'];
        $type = 'Comment';
    } else {
        $votedOnID = $_GET['reply_id'];
        $type = 'Reply';
    }

    $query = "SELECT Value FROM VOTE WHERE VotedOnID = ? AND Owner = ? AND Type = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iis", $votedOnID, $userId, $type);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $vote = $result->fetch_assoc();
        echo json_encode(['user_vote' => $vote['Value'] == 1 ? 'upvote' : 'downvote']);
    } else {
        echo json_encode(['user_vote' => null]);
    }
}
