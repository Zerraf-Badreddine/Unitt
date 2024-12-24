<?php
session_start();
include 'db_connection.php';

if (isset($_SESSION['USERID']) && isset($_GET['post_id'])) {
    $userId = $_SESSION['USERID'];
    $postId = $_GET['post_id'];

    $query = "SELECT Value FROM VOTE WHERE VotedOnID = ? AND Owner = ? AND Type = 'Post'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $postId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $vote = $result->fetch_assoc();
        echo json_encode(['user_vote' => $vote['Value'] == 1 ? 'upvote' : 'downvote']);
    } else {
        echo json_encode(['user_vote' => null]);
    }
}
?>

