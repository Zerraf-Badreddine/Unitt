<?php
session_start();
include 'db_connection.php';

if (isset($_SESSION['USERID']) && isset($_POST['post_id']) && isset($_POST['vote_type'])) {
    $userId = $_SESSION['USERID'];
    $postId = $_POST['post_id'];
    $voteType = $_POST['vote_type'];
    $voteCount = 0;

    $conn->begin_transaction();

    try {
        if ($voteType === 'upvote') {
            $query = "INSERT INTO VOTE (Type, Value, VotedOnID, Owner) 
                      VALUES ('Post', 1, ?, ?) 
                      ON DUPLICATE KEY UPDATE Value = 1";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $postId, $userId);
            $stmt->execute();

            $voteCount = 1;
            $updatePostVote = "UPDATE POST SET VoteCount = VoteCount + 1 WHERE ID = ?";
            $stmt = $conn->prepare($updatePostVote);
            $stmt->bind_param("i", $postId);
            $stmt->execute();
        } elseif ($voteType === 'downvote') {
            $query = "INSERT INTO VOTE (Type, Value, VotedOnID, Owner) 
                      VALUES ('Post', -1, ?, ?) 
                      ON DUPLICATE KEY UPDATE Value = -1";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $postId, $userId);
            $stmt->execute();

            $voteCount = -1;
            $updatePostVote = "UPDATE POST SET VoteCount = VoteCount - 1 WHERE ID = ?";
            $stmt = $conn->prepare($updatePostVote);
            $stmt->bind_param("i", $postId);
            $stmt->execute();
        } elseif ($voteType === 'remove') {
            $query = "DELETE FROM VOTE WHERE VotedOnID = ? AND Owner = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $postId, $userId);
            $stmt->execute();

            $voteCount = 0;
            $updatePostVote = "UPDATE POST SET VoteCount = VoteCount - 1 WHERE ID = ?";
            $stmt = $conn->prepare($updatePostVote);
            $stmt->bind_param("i", $postId);
            $stmt->execute();
        }

        $conn->commit();
        echo json_encode(['success' => true, 'new_vote_count' => $voteCount]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false]);
    }
}
?>

